# Discord Release Notifications

[🇫🇷 Français](Discord-Release-Notifications) · 🇬🇧 English

Each GitHub Release publication automatically sends a notification to a Discord channel via a webhook.

---

## How it works

The existing workflow `.github/workflows/generate-version-migration.yml` is triggered on `release: published`. It contains two jobs:

1. `create-migration` (existing): version migration, asset build, upload of the `hlstatsx-ce-vX.Y.Z.zip` archive to the Release.
2. `notify-discord` (new): runs **after** `create-migration` so that the archive is included in the notification. It runs even if the first job fails (only a cancellation stops it). In that case, the notification is sent without the archive.

The `notify-discord` job executes `.github/scripts/discord_release_notify.py` (Python, standard library only):

| Step | Function |
|-------|----------|
| Retrieval | `fetch_release()` re-reads the Release via the GitHub API (up-to-date assets). If the API fails, the script uses the event payload. |
| Construction | `build_embeds()` and `build_messages()` construct the embeds within Discord limits. |
| Sending | `post()` sends a JSON `POST` to the webhook, with error handling and retries. |
| Errors | Any unrecoverable error fails the job with an explicit `::error::` message. |

Security:

- Job permissions: `contents: read` only.
- No Release value is injected into a shell command. The script reads the JSON payload from `GITHUB_EVENT_PATH`.
- The webhook URL is never displayed (GitHub also masks secrets in logs).
- `allowed_mentions: {"parse": []}`: an `@everyone` or role mention in the notes does not notify anyone.
- `concurrency` by Release ID: two simultaneous runs for the same Release are not sent in parallel.

## Files

| File | Role |
|---------|------|
| `.github/workflows/generate-version-migration.yml` | Addition of the `notify-discord` job |
| `.github/scripts/discord_release_notify.py` | Retrieval, construction, sending |
| `.github/scripts/test_discord_release_notify.py` | Unit tests (no actual sending) |
| `wiki/Discord-Release-Notifications.md` | This page |

`.github/` is excluded from the release archive (`export-ignore`).

## Configuring the `DISCORD_WEBHOOK_URL` secret

1. Discord: **Channel Settings → Integrations → Webhooks → New Webhook**, then **Copy Webhook URL**.
   Use the URL as is, **without** the `/github` suffix: the message is constructed by the workflow.
2. GitHub: **Settings → Secrets and variables → Actions → New repository secret**.
   - Name: `DISCORD_WEBHOOK_URL`
   - Secret: the webhook URL

   Or via command line (the value is requested in a masked manner):

   ```bash
   gh secret set DISCORD_WEBHOOK_URL
   ```

The name and avatar displayed on Discord are those of the webhook, configured on the Discord side.

## Publishing a Release

1. Update `RELEASE_NOTES.md`.
2. GitHub: **Releases → Draft a new release**, choose or create the tag (`v1.0.0`), paste the notes in the description.
3. Check **Set as a pre-release** if needed.
4. **Publish release**.

| Action | Notification |
|--------|--------------|
| Publish a Release | Yes |
| Publish a Pre-release | Yes |
| Save a draft | No |
| Push a tag only | No |
| Modify an already published Release | No |
| Convert a Pre-release to a stable Release | No (`released` event, not `published`) |
| Manually re-run the job (*Re-run*) | Yes, new send |

## Pre-releases

- Orange color (stable: green).
- 🧪 icon in the title (stable: 🚀).
- **Type** field: `Pre-release` (stable: `Stable`).

## Downloads

- Each asset attached to the Release appears with its name, direct link, and size (`4.6 MB`).
- Names containing spaces, parentheses, or Markdown characters are escaped.
- Without assets, the **Files** section is omitted. Links remain displayed: Release page, repository, `.zip` and `.tar.gz` sources of the tag.
- With many assets, the list is distributed across multiple fields and embeds.

## Release notes and Discord limits

- The full Release description is sent, without truncation.
- Markdown adaptations: headings `####` to `######` converted to bold (Discord only renders `#` to `###`), images converted to links, HTML comments removed, CRLF line breaks normalized.
- Notes are split by lines into blocks of 3,900 characters (Discord limit: 4,096 per description). A heading is never left alone at the end of a block, and a cut code block is closed then reopened.
- Embeds are grouped into messages of at most 10 embeds and 6,000 characters. Long notes therefore produce multiple consecutive messages.
- Empty description: *No release notes.*

## Notification example

Release `v1.0.0-beta6` (pre-release, notes from `RELEASE_NOTES.md`, 5,500 characters):

```
Message 1
┌ [avatar] author ─────────────────────────────── (orange)
│ 🧪 hlstatsx-community-edition-laravel — 1.0.0-beta6   (link to the Release)
│ This release adds a hit-location view on player profiles, …
│ ## Highlights
│ - Player profiles show where the player's shots land …
│ … (up to « Admin panel »)
│ 🏷️ Version `v1.0.0-beta6`  📦 Type Pre-release  📅 Publication 15 December 2026 22:00
│ 👤 Author …                📁 Repository Royal-Multi-Gamers/hlstatsx-community-edition-laravel
└───────────────────────────────────────────────────────
┌ 📝 Release notes (2/2) ───────────────────── (orange)
│ ## Database
│ - New migration `2026_12_15_000001_convert_myisam_tables_to_innodb` …
│ ## Upgrade notes …
└───────────────────────────────────────────────────────
Message 2
┌ 📥 Downloads ──────────────────────────── (orange)
│ Files
│ hlstatsx-ce-v1.0.0-beta6.zip — 4.6 MB
│ 🔗 Links
│ Release page • GitHub Repository • Sources (zip) • Sources (tar.gz)
│ Royal Multi Gamers • 12/15/2026 22:00
└───────────────────────────────────────────────────────
```

The date uses the Discord format `<t:…:f>`: each member sees it in their timezone.

## Tests

The tests do not send anything to Discord (the network is simulated):

```bash
python -m unittest discover -s .github/scripts -v
```

They cover: stable Release, Pre-release, empty description, long description, very long line, cut code blocks, multiple assets, 120 assets, no assets, special characters and emojis, neutralized mentions, HTTP errors (400, 404, 429, 502), network errors, ignored draft, missing secret.

Local preview of the JSON sent, without sending:

```bash
python .github/scripts/discord_release_notify.py --dry-run path/to/event.json
```

`event.json` has the shape of a GitHub `release` event: `{"release": {...}, "repository": {"full_name": "owner/repo"}}`.

## Troubleshooting

Errors appear in **Actions → Generate Version Migration → notify-discord → Send Discord notification**.

| Message | Cause | Solution |
|---------|-------|----------|
| `DISCORD_WEBHOOK_URL is not set` | Secret missing | Create the secret (see above) |
| `is not a Discord webhook URL` | Invalid or partially copied URL | Re-copy the URL from Discord |
| `must be a classic webhook, without the /github…` | URL with `/github` or `/slack` suffix | Remove the suffix |
| `HTTP 401` / `HTTP 404 Unknown Webhook` | Webhook deleted or regenerated | Create a webhook and update the secret |
| `HTTP 400 Invalid Form Body` | Payload rejected by Discord (details are displayed) | Open an issue with the message; test with `--dry-run` |
| `Discord rate limit, retrying` | HTTP 429 | Automatic: wait for the `retry_after` delay, up to 4 attempts |
| `Discord HTTP 5xx, retrying` / `Network error` | Discord unavailable | Automatic (4 attempts), otherwise re-run the job later |
| `Could not re-read the release from the API` (warning) | GitHub API unavailable | Not critical: the event payload is used, assets added after publication may be missing |

If the webhook has been exposed (log, capture, message), regenerate it in Discord and then update the secret.

---

← [Home](Home-en)
