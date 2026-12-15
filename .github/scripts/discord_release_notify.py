#!/usr/bin/env python3
"""Post a GitHub Release to a Discord webhook as one or more embeds.

Standard library only. Reads the release from the GitHub API (falls back to the
event payload), builds Discord payloads within Discord's limits, and POSTs them.

Environment:
    DISCORD_WEBHOOK_URL   classic Discord webhook (not the /github variant)
    GITHUB_EVENT_PATH     release event payload (set by GitHub Actions)
    GITHUB_TOKEN          optional, to re-read the release and get late assets
    GITHUB_API_URL        default https://api.github.com
    PROJECT_NAME          optional, defaults to the repository name

Local preview, nothing is sent:
    python discord_release_notify.py --dry-run path/to/event.json
"""

import json
import os
import re
import sys
import time
import urllib.error
import urllib.parse
import urllib.request
from datetime import datetime

# Discord limits: https://discord.com/developers/docs/resources/message#embed-object-embed-limits
DESCRIPTION_MAX = 4096
TITLE_MAX = 256
FIELD_VALUE_MAX = 1024
EMBEDS_PER_MESSAGE = 10
CHARS_PER_MESSAGE = 6000
CHUNK_SIZE = 3900  # under DESCRIPTION_MAX, leaves room for a closing code fence

COLOR_STABLE = 0x2ECC71
COLOR_PRERELEASE = 0xE67E22
FOOTER = "Royal Multi Gamers"
USER_AGENT = "release-discord-notifier"
MAX_ATTEMPTS = 4


class NotifyError(Exception):
    pass


# --------------------------------------------------------------------------- #
# Release data
# --------------------------------------------------------------------------- #

def load_event(path):
    with open(path, encoding="utf-8") as fh:
        return json.load(fh)


def fetch_release(event, token, api_url):
    """Re-read the release so assets uploaded after publication are included."""
    release = event["release"]
    repo = event.get("repository", {}).get("full_name")
    if not token or not repo:
        return release
    url = f"{api_url.rstrip('/')}/repos/{repo}/releases/{release['id']}"
    req = urllib.request.Request(url, headers={
        "Authorization": f"Bearer {token}",
        "Accept": "application/vnd.github+json",
        "User-Agent": USER_AGENT,
    })
    try:
        with urllib.request.urlopen(req, timeout=20) as resp:
            return json.load(resp)
    except (urllib.error.URLError, TimeoutError, ValueError) as exc:
        print(f"::warning::Could not re-read the release from the API ({exc}); using the event payload.")
        return release


# --------------------------------------------------------------------------- #
# Formatting helpers
# --------------------------------------------------------------------------- #

def escape_md(text):
    return re.sub(r"([\\*_~`|\[\]>#])", r"\\\1", text)


def safe_url(url):
    # Parentheses or spaces would end a Markdown link early.
    return url.replace(" ", "%20").replace("(", "%28").replace(")", "%29")


def human_size(size):
    size = float(size or 0)
    for unit in ("o", "Ko", "Mo", "Go"):
        if size < 1024 or unit == "Go":
            return f"{size:.0f} {unit}" if unit == "o" else f"{size:.1f} {unit}".replace(".", ",")
        size /= 1024


def truncate(text, limit):
    return text if len(text) <= limit else text[: limit - 1] + "…"


def discord_markdown(body):
    """Adapt GitHub Markdown to what Discord renders."""
    body = (body or "").replace("\r\n", "\n").replace("\r", "\n")
    body = re.sub(r"<!--.*?-->", "", body, flags=re.S)
    # Discord only renders #, ## and ###; deeper headings become bold lines.
    body = re.sub(r"^#{4,6}\s+(.+?)\s*#*$", r"**\1**", body, flags=re.M)
    # Images do not render inside embeds; keep them as links.
    body = re.sub(r"!\[([^\]]*)\]\(([^)]+)\)", lambda m: f"[{m.group(1) or 'image'}]({m.group(2)})", body)
    return re.sub(r"\n{3,}", "\n\n", body).strip()


def split_notes(text, size=CHUNK_SIZE):
    """Split on line boundaries; never cut silently, keep code fences balanced."""
    lines = []
    for line in text.split("\n"):
        cut = size - 10  # room for a reopened code fence
        while len(line) > cut:  # a single line longer than a chunk
            lines.append(line[:cut])
            line = line[cut:]
        lines.append(line)

    chunks, current, in_fence = [], [], False
    length = 0
    for line in lines:
        if current and length + len(line) + 1 > size:
            carry = []
            if in_fence:
                current.append("```")
            else:  # don't leave a heading orphaned at the bottom of a chunk
                while len(current) > 1 and (not current[-1].strip() or current[-1].startswith("#")):
                    carry.insert(0, current.pop())
            chunks.append("\n".join(current).strip("\n"))
            current = ["```"] if in_fence else carry
            length = sum(len(x) + 1 for x in current)
        current.append(line)
        length += len(line) + 1
        if line.lstrip().startswith("```"):
            in_fence = not in_fence
    if current:
        chunks.append("\n".join(current).strip("\n"))
    return [c for c in chunks if c.strip()]


def pack_lines(lines, limit=FIELD_VALUE_MAX):
    """Group lines into blocks of at most `limit` characters."""
    blocks, current = [], ""
    for line in lines:
        line = truncate(line, limit)
        if current and len(current) + len(line) + 1 > limit:
            blocks.append(current)
            current = ""
        current = f"{current}\n{line}" if current else line
    if current:
        blocks.append(current)
    return blocks


# --------------------------------------------------------------------------- #
# Discord payloads
# --------------------------------------------------------------------------- #

def embed_size(embed):
    total = len(embed.get("title", "")) + len(embed.get("description", ""))
    total += len(embed.get("footer", {}).get("text", "")) + len(embed.get("author", {}).get("name", ""))
    for field in embed.get("fields", []):
        total += len(field["name"]) + len(field["value"])
    return total


def build_embeds(release, repo, project, server_url="https://github.com"):
    pre = bool(release.get("prerelease"))
    color = COLOR_PRERELEASE if pre else COLOR_STABLE
    tag = release.get("tag_name") or "?"
    name = release.get("name") or tag
    repo_url = f"{server_url}/{repo}"
    author = release.get("author") or {}
    published = release.get("published_at") or release.get("created_at")

    date_value = "—"
    if published:
        stamp = int(datetime.fromisoformat(published.replace("Z", "+00:00")).timestamp())
        date_value = f"<t:{stamp}:f>"

    header = {
        "title": truncate(f"{'🧪' if pre else '🚀'} {project} — {name}", TITLE_MAX),
        "url": release.get("html_url") or repo_url,
        "color": color,
        "fields": [
            {"name": "🏷️ Version", "value": truncate(f"`{tag}`", FIELD_VALUE_MAX), "inline": True},
            {"name": "📦 Type", "value": "Pre-release" if pre else "Stable", "inline": True},
            {"name": "📅 Publication", "value": date_value, "inline": True},
            {"name": "👤 Auteur", "value": escape_md(author.get("login", "inconnu")), "inline": True},
            {"name": "📁 Dépôt", "value": f"[{escape_md(repo)}]({repo_url})", "inline": True},
        ],
    }
    if author.get("login"):
        header["author"] = {"name": author["login"]}
        if author.get("html_url"):
            header["author"]["url"] = author["html_url"]
        if author.get("avatar_url"):
            header["author"]["icon_url"] = author["avatar_url"]

    notes = split_notes(discord_markdown(release.get("body")))
    embeds = [header]
    if not notes:
        header["description"] = "*Aucune note de version.*"
    for i, chunk in enumerate(notes):
        if i == 0:
            header["description"] = chunk
        else:
            embeds.append({"title": f"📝 Notes de version ({i + 1}/{len(notes)})", "color": color, "description": chunk})

    assets = [a for a in release.get("assets") or [] if a.get("browser_download_url")]
    asset_lines = [
        f"[{escape_md(a.get('name', 'fichier'))}]({safe_url(a['browser_download_url'])}) — {human_size(a.get('size'))}"
        for a in assets
    ]
    file_fields = [
        {"name": "Fichiers" if i == 0 else "Fichiers (suite)", "value": block}
        for i, block in enumerate(pack_lines(asset_lines))
    ]
    # At most 4 full fields per embed keeps each embed under the 6000-character cap.
    while len(file_fields) > 4:
        embeds.append({"title": "📥 Téléchargements", "color": color, "fields": file_fields[:4]})
        file_fields = file_fields[4:]
    downloads = {"title": "📥 Téléchargements", "color": color, "fields": file_fields}

    quoted_tag = urllib.parse.quote(tag, safe="")
    links = [
        f"[Page de la Release]({safe_url(release.get('html_url') or repo_url)})",
        f"[Dépôt GitHub]({repo_url})",
        f"[Sources (zip)]({repo_url}/archive/refs/tags/{quoted_tag}.zip)",
        f"[Sources (tar.gz)]({repo_url}/archive/refs/tags/{quoted_tag}.tar.gz)",
    ]
    downloads["fields"].append({"name": "🔗 Liens", "value": " • ".join(links)})
    downloads["footer"] = {"text": FOOTER}
    if published:
        downloads["timestamp"] = published
    embeds.append(downloads)
    return embeds


def build_messages(embeds):
    """Group embeds into webhook messages within Discord's per-message limits."""
    messages, current, size = [], [], 0
    for embed in embeds:
        n = embed_size(embed)
        if current and (len(current) >= EMBEDS_PER_MESSAGE or size + n > CHARS_PER_MESSAGE):
            messages.append(current)
            current, size = [], 0
        current.append(embed)
        size += n
    if current:
        messages.append(current)
    # Release notes can contain @everyone or role mentions: never ping anyone.
    return [{"embeds": m, "allowed_mentions": {"parse": []}} for m in messages]


# --------------------------------------------------------------------------- #
# Sending
# --------------------------------------------------------------------------- #

def check_webhook(url):
    if not url:
        raise NotifyError("DISCORD_WEBHOOK_URL is not set. Add it under Settings > Secrets and variables > Actions.")
    parsed = urllib.parse.urlparse(url)
    if parsed.scheme != "https" or parsed.hostname not in ("discord.com", "discordapp.com", "ptb.discord.com", "canary.discord.com") \
            or not parsed.path.startswith("/api/webhooks/"):
        raise NotifyError("DISCORD_WEBHOOK_URL is not a Discord webhook URL.")
    if parsed.path.rstrip("/").endswith(("/github", "/slack")):
        raise NotifyError("DISCORD_WEBHOOK_URL must be a classic webhook, without the /github or /slack suffix.")


def post(webhook_url, payload, opener=urllib.request.urlopen, sleep=time.sleep):
    """POST one message; retries on 429, 5xx and network errors. Never logs the URL."""
    sep = "&" if "?" in webhook_url else "?"
    data = json.dumps(payload, ensure_ascii=False).encode("utf-8")
    for attempt in range(1, MAX_ATTEMPTS + 1):
        req = urllib.request.Request(f"{webhook_url}{sep}wait=true", data=data, method="POST", headers={
            "Content-Type": "application/json",
            "User-Agent": USER_AGENT,
        })
        try:
            with opener(req, timeout=20) as resp:
                return resp.status
        except urllib.error.HTTPError as exc:
            body = exc.read().decode("utf-8", "replace")[:500]
            if exc.code == 429 and attempt < MAX_ATTEMPTS:
                try:
                    wait = float(json.loads(body).get("retry_after", 1))
                except ValueError:
                    wait = 2.0
                print(f"Discord rate limit, retrying in {wait:.1f}s")
                sleep(min(wait, 60))
                continue
            if exc.code >= 500 and attempt < MAX_ATTEMPTS:
                print(f"Discord HTTP {exc.code}, retrying")
                sleep(2 ** attempt)
                continue
            raise NotifyError(f"Discord answered HTTP {exc.code}: {body}") from None
        except (urllib.error.URLError, TimeoutError, ConnectionError) as exc:
            reason = getattr(exc, "reason", exc)
            if attempt < MAX_ATTEMPTS:
                print(f"Network error ({reason}), retrying")
                sleep(2 ** attempt)
                continue
            raise NotifyError(f"Could not reach Discord: {reason}") from None
    raise NotifyError("Discord did not accept the message.")


def main(argv):
    dry_run = "--dry-run" in argv
    args = [a for a in argv if a != "--dry-run"]
    event_path = args[0] if args else os.environ.get("GITHUB_EVENT_PATH")
    if not event_path:
        raise NotifyError("No event payload: set GITHUB_EVENT_PATH or pass a path.")

    event = load_event(event_path)
    if "release" not in event:
        raise NotifyError("The event payload has no release.")
    if event["release"].get("draft"):
        print("Draft release, nothing to send.")
        return 0

    repo = event.get("repository", {}).get("full_name") or os.environ.get("GITHUB_REPOSITORY", "")
    project = os.environ.get("PROJECT_NAME") or repo.split("/")[-1]
    release = event["release"] if dry_run else fetch_release(
        event, os.environ.get("GITHUB_TOKEN"), os.environ.get("GITHUB_API_URL", "https://api.github.com"))
    messages = build_messages(build_embeds(release, repo, project, os.environ.get("GITHUB_SERVER_URL", "https://github.com")))

    if dry_run:
        if hasattr(sys.stdout, "reconfigure"):
            sys.stdout.reconfigure(encoding="utf-8")  # Windows consoles default to cp1252
        print(json.dumps(messages, ensure_ascii=False, indent=2))
        return 0

    webhook = os.environ.get("DISCORD_WEBHOOK_URL", "").strip()
    check_webhook(webhook)
    for i, message in enumerate(messages, 1):
        status = post(webhook, message)
        print(f"Message {i}/{len(messages)} sent (HTTP {status}, {len(message['embeds'])} embed(s)).")
    return 0


if __name__ == "__main__":
    try:
        sys.exit(main(sys.argv[1:]))
    except NotifyError as exc:
        print(f"::error::{exc}")
        sys.exit(1)
