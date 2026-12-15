"""Tests for discord_release_notify.py. No request ever reaches Discord.

Run: python -m unittest discover -s .github/scripts -v
"""

import io
import json
import os
import sys
import tempfile
import unittest
import urllib.error
from unittest import mock

sys.path.insert(0, os.path.dirname(__file__))
import discord_release_notify as n  # noqa: E402

REPO = "Royal-Multi-Gamers/hlstatsx-community-edition-laravel"
FAKE_HOOK = "https://discord.com/api/webhooks/123/fake-token"


def release(**over):
    data = {
        "id": 1,
        "tag_name": "v1.0.0",
        "name": "1.0.0",
        "body": "## Highlights\n\n- Item **bold**\n- [link](https://example.com)",
        "draft": False,
        "prerelease": False,
        "html_url": f"https://github.com/{REPO}/releases/tag/v1.0.0",
        "published_at": "2026-12-15T20:00:00Z",
        "author": {"login": "octocat", "html_url": "https://github.com/octocat", "avatar_url": "https://avatars.example/1"},
        "assets": [],
    }
    data.update(over)
    return data


def asset(name, size=1048576):
    return {"name": name, "size": size, "browser_download_url": f"https://github.com/{REPO}/releases/download/v1.0.0/{name}"}


def messages_for(rel):
    return n.build_messages(n.build_embeds(rel, REPO, "HLStatsX CE Laravel"))


def all_embeds(msgs):
    return [e for m in msgs for e in m["embeds"]]


def assert_discord_limits(test, msgs):
    for m in msgs:
        test.assertLessEqual(len(m["embeds"]), n.EMBEDS_PER_MESSAGE)
        test.assertLessEqual(sum(n.embed_size(e) for e in m["embeds"]), n.CHARS_PER_MESSAGE)
        test.assertEqual(m["allowed_mentions"], {"parse": []})
        for e in m["embeds"]:
            test.assertLessEqual(len(e.get("title", "")), n.TITLE_MAX)
            test.assertLessEqual(len(e.get("description", "")), n.DESCRIPTION_MAX)
            test.assertLessEqual(len(e.get("fields", [])), 25)
            for f in e.get("fields", []):
                test.assertTrue(f["value"])
                test.assertLessEqual(len(f["value"]), n.FIELD_VALUE_MAX)
        json.dumps(m)  # serialisable


class BuildTests(unittest.TestCase):
    def test_stable_release(self):
        msgs = messages_for(release())
        head = msgs[0]["embeds"][0]
        self.assertEqual(head["color"], n.COLOR_STABLE)
        self.assertIn("HLStatsX CE Laravel — 1.0.0", head["title"])
        self.assertIn("## Highlights", head["description"])
        fields = {f["name"]: f["value"] for f in head["fields"]}
        self.assertEqual(fields["📦 Type"], "Stable")
        self.assertEqual(fields["🏷️ Version"], "`v1.0.0`")
        self.assertIn("<t:", fields["📅 Publication"])
        self.assertEqual(head["author"]["name"], "octocat")
        last = msgs[-1]["embeds"][-1]
        self.assertEqual(last["footer"]["text"], "Royal Multi Gamers")
        self.assertEqual(last["timestamp"], "2026-12-15T20:00:00Z")
        assert_discord_limits(self, msgs)

    def test_prerelease(self):
        msgs = messages_for(release(prerelease=True, tag_name="v1.0.0-beta6"))
        head = msgs[0]["embeds"][0]
        self.assertEqual(head["color"], n.COLOR_PRERELEASE)
        self.assertIn("Pre-release", json.dumps(head, ensure_ascii=False))
        self.assertTrue(all(e["color"] == n.COLOR_PRERELEASE for e in all_embeds(msgs)))

    def test_empty_and_missing_body(self):
        for body in ("", None, "  \r\n "):
            head = messages_for(release(body=body))[0]["embeds"][0]
            self.assertEqual(head["description"], "*Aucune note de version.*")

    def test_long_body_is_split_not_truncated(self):
        body = "\n".join(f"- line {i} " + "x" * 80 for i in range(400))  # ~36k chars
        msgs = messages_for(release(body=body))
        assert_discord_limits(self, msgs)
        self.assertGreater(len(msgs), 1)
        text = "\n".join(e.get("description", "") for e in all_embeds(msgs))
        for i in range(400):
            self.assertIn(f"- line {i} ", text)

    def test_code_fence_stays_balanced_across_chunks(self):
        body = "```\n" + "\n".join("code " * 30 for _ in range(300)) + "\n```"
        for e in all_embeds(messages_for(release(body=body))):
            if "description" in e:
                self.assertEqual(e["description"].count("```") % 2, 0)

    def test_heading_is_not_left_at_end_of_chunk(self):
        chunks = n.split_notes("a" * 3800 + "\n\n## Next\n\n" + "b" * 200)
        self.assertEqual(len(chunks), 2)
        self.assertTrue(chunks[1].startswith("## Next"))
        self.assertNotIn("## Next", chunks[0])

    def test_single_huge_line(self):
        msgs = messages_for(release(body="y" * 20000))
        assert_discord_limits(self, msgs)
        self.assertEqual("".join(e.get("description", "") for e in all_embeds(msgs)).count("y"), 20000)

    def test_multiple_assets_with_special_names(self):
        assets = [asset("hlstatsx-ce-v1.0.0.zip"), asset("notes (FR) [final].txt", 512), asset("a b_c*.tar.gz", 3 * 1024**3)]
        msgs = messages_for(release(assets=assets))
        files = next(f["value"] for e in all_embeds(msgs) for f in e.get("fields", []) if f["name"] == "Fichiers")
        self.assertIn("hlstatsx-ce-v1.0.0.zip", files)
        self.assertIn("1,0 Mo", files)
        self.assertIn("512 o", files)
        self.assertIn("3,0 Go", files)
        self.assertIn(r"notes (FR) \[final\].txt", files)
        self.assertIn("notes%20%28FR%29%20[final].txt", files)
        self.assertIn(r"a b\_c\*.tar.gz", files)

    def test_many_assets(self):
        assets = [asset(f"build-{i:03d}-" + "x" * 60 + ".zip") for i in range(120)]
        msgs = messages_for(release(assets=assets))
        assert_discord_limits(self, msgs)
        text = json.dumps(msgs)
        for i in range(120):
            self.assertIn(f"build-{i:03d}-", text)

    def test_no_assets_shows_only_links(self):
        last = all_embeds(messages_for(release(assets=[])))[-1]
        names = [f["name"] for f in last["fields"]]
        self.assertEqual(names, ["🔗 Liens"])
        links = last["fields"][0]["value"]
        self.assertIn(f"https://github.com/{REPO}/archive/refs/tags/v1.0.0.zip", links)
        self.assertIn(f"https://github.com/{REPO}/archive/refs/tags/v1.0.0.tar.gz", links)

    def test_special_characters_and_emojis(self):
        body = "### Nouveautés 🎉\n\nÉté — « citations » 中文 ✔ ✘ @everyone <@&123>\n#### Sous-titre\n<!-- hidden -->\n![shot](https://img.example/a.png)"
        msgs = messages_for(release(name="Spécial 🚀 \"quotes\" $(rm -rf /)", body=body))
        head = msgs[0]["embeds"][0]
        self.assertIn("🎉", head["description"])
        self.assertIn("中文", head["description"])
        self.assertIn("**Sous-titre**", head["description"])
        self.assertNotIn("hidden", head["description"])
        self.assertIn("[shot](https://img.example/a.png)", head["description"])
        self.assertIn("$(rm -rf /)", head["title"])  # data only, never executed
        self.assertEqual(msgs[0]["allowed_mentions"], {"parse": []})
        raw = json.dumps(msgs[0], ensure_ascii=False).encode("utf-8")
        self.assertEqual(json.loads(raw), msgs[0])

    def test_crlf_bodies(self):
        head = messages_for(release(body="## A\r\n\r\n\r\n\r\n- b\r\n"))[0]["embeds"][0]
        self.assertEqual(head["description"], "## A\n\n- b")


class WebhookCheckTests(unittest.TestCase):
    def test_rejects_missing_and_wrong_urls(self):
        for url in ("", "http://discord.com/api/webhooks/1/x", "https://evil.example/api/webhooks/1/x",
                    "https://discord.com/api/webhooks/1/x/github", "https://discord.com/api/webhooks/1/x/slack"):
            with self.assertRaises(n.NotifyError):
                n.check_webhook(url)

    def test_accepts_classic_webhook(self):
        n.check_webhook(FAKE_HOOK)


class FakeResponse:
    status = 200

    def __enter__(self):
        return self

    def __exit__(self, *a):
        return False


def http_error(code, body=b"{}"):
    return urllib.error.HTTPError("https://discord.invalid", code, "err", {}, io.BytesIO(body))


class PostTests(unittest.TestCase):
    def setUp(self):
        self.sleeps = []
        self.requests = []

    def opener(self, outcomes):
        outcomes = list(outcomes)

        def fake(req, timeout):
            self.requests.append(req)
            outcome = outcomes.pop(0)
            if isinstance(outcome, Exception):
                raise outcome
            return outcome
        return fake

    def test_success_sends_json_post(self):
        status = n.post(FAKE_HOOK, {"embeds": [{"title": "é 🚀"}]}, opener=self.opener([FakeResponse()]), sleep=self.sleeps.append)
        self.assertEqual(status, 200)
        req = self.requests[0]
        self.assertEqual(req.get_method(), "POST")
        self.assertEqual(req.get_header("Content-type"), "application/json")
        self.assertTrue(req.full_url.endswith("?wait=true"))
        self.assertEqual(json.loads(req.data.decode("utf-8"))["embeds"][0]["title"], "é 🚀")

    def test_rate_limit_is_retried(self):
        outcomes = [http_error(429, b'{"retry_after": 1.5}'), FakeResponse()]
        self.assertEqual(n.post(FAKE_HOOK, {}, opener=self.opener(outcomes), sleep=self.sleeps.append), 200)
        self.assertEqual(self.sleeps, [1.5])

    def test_server_error_is_retried_then_fails(self):
        outcomes = [http_error(502)] * n.MAX_ATTEMPTS
        with self.assertRaises(n.NotifyError) as ctx:
            n.post(FAKE_HOOK, {}, opener=self.opener(outcomes), sleep=self.sleeps.append)
        self.assertIn("HTTP 502", str(ctx.exception))
        self.assertEqual(len(self.requests), n.MAX_ATTEMPTS)

    def test_client_error_fails_fast_without_leaking_url(self):
        outcomes = [http_error(400, b'{"message": "Invalid Form Body", "code": 50035}')]
        with self.assertRaises(n.NotifyError) as ctx:
            n.post(FAKE_HOOK, {}, opener=self.opener(outcomes), sleep=self.sleeps.append)
        self.assertIn("HTTP 400", str(ctx.exception))
        self.assertIn("Invalid Form Body", str(ctx.exception))
        self.assertNotIn("fake-token", str(ctx.exception))
        self.assertEqual(len(self.requests), 1)

    def test_unknown_webhook_404(self):
        with self.assertRaises(n.NotifyError):
            n.post(FAKE_HOOK, {}, opener=self.opener([http_error(404, b'{"message": "Unknown Webhook"}')]), sleep=self.sleeps.append)

    def test_network_error_is_retried(self):
        outcomes = [urllib.error.URLError("timed out"), FakeResponse()]
        self.assertEqual(n.post(FAKE_HOOK, {}, opener=self.opener(outcomes), sleep=self.sleeps.append), 200)

    def test_network_error_gives_up(self):
        outcomes = [urllib.error.URLError("no route")] * n.MAX_ATTEMPTS
        with self.assertRaises(n.NotifyError) as ctx:
            n.post(FAKE_HOOK, {}, opener=self.opener(outcomes), sleep=self.sleeps.append)
        self.assertNotIn("fake-token", str(ctx.exception))


class MainTests(unittest.TestCase):
    def write_event(self, rel):
        fh = tempfile.NamedTemporaryFile("w", suffix=".json", delete=False, encoding="utf-8")
        json.dump({"action": "published", "release": rel, "repository": {"full_name": REPO}}, fh)
        fh.close()
        self.addCleanup(os.unlink, fh.name)
        return fh.name

    def test_draft_is_ignored(self):
        path = self.write_event(release(draft=True))
        with mock.patch.object(n, "post") as post, mock.patch.dict(os.environ, {"DISCORD_WEBHOOK_URL": FAKE_HOOK}):
            self.assertEqual(n.main([path]), 0)
        post.assert_not_called()

    def test_missing_secret_fails_loudly(self):
        path = self.write_event(release())
        with mock.patch.dict(os.environ, {"DISCORD_WEBHOOK_URL": "", "GITHUB_TOKEN": ""}):
            with self.assertRaises(n.NotifyError):
                n.main([path])

    def test_sends_every_message(self):
        path = self.write_event(release(body="z" * 15000))
        with mock.patch.object(n, "post", return_value=200) as post, \
                mock.patch.dict(os.environ, {"DISCORD_WEBHOOK_URL": FAKE_HOOK, "GITHUB_TOKEN": ""}), \
                mock.patch("sys.stdout", new_callable=io.StringIO):
            n.main([path])
        self.assertGreater(post.call_count, 1)
        self.assertTrue(all(c.args[0] == FAKE_HOOK for c in post.call_args_list))

    def test_dry_run_sends_nothing(self):
        path = self.write_event(release())
        with mock.patch.object(n, "post") as post, mock.patch("sys.stdout", new_callable=io.StringIO) as out:
            n.main(["--dry-run", path])
        post.assert_not_called()
        self.assertIn('"embeds"', out.getvalue())


if __name__ == "__main__":
    unittest.main()
