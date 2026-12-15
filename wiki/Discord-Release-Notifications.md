# Notifications Discord des Releases

🇫🇷 Français · [🇬🇧 English](Discord-Release-Notifications-en)

Chaque publication d'une GitHub Release envoie automatiquement une notification dans un salon Discord, via un webhook.

---

## Fonctionnement

Le workflow existant `.github/workflows/generate-version-migration.yml` se déclenche sur `release: published`. Il contient deux jobs :

1. `create-migration` (existant) : migration de version, build des assets, upload de l'archive `hlstatsx-ce-vX.Y.Z.zip` sur la Release.
2. `notify-discord` (nouveau) : lancé **après** `create-migration`, pour que l'archive figure dans la notification. Il tourne même si le premier job échoue (seule une annulation l'arrête). Dans ce cas, la notification part sans l'archive.

Le job `notify-discord` exécute `.github/scripts/discord_release_notify.py` (Python, bibliothèque standard uniquement) :

| Étape | Fonction |
|-------|----------|
| Récupération | `fetch_release()` relit la Release via l'API GitHub (assets à jour). Si l'API échoue, le script utilise le payload de l'événement. |
| Construction | `build_embeds()` et `build_messages()` construisent les embeds dans les limites Discord. |
| Envoi | `post()` envoie un `POST` JSON sur le webhook, avec gestion des erreurs et des nouvelles tentatives. |
| Erreurs | Toute erreur non récupérable fait échouer le job avec un message `::error::` explicite. |

Sécurité :

- Permissions du job : `contents: read` uniquement.
- Aucune valeur de la Release n'est injectée dans une commande shell. Le script lit le payload JSON depuis `GITHUB_EVENT_PATH`.
- L'URL du webhook n'est jamais affichée (GitHub masque aussi les secrets dans les logs).
- `allowed_mentions: {"parse": []}` : un `@everyone` ou une mention de rôle dans les notes ne notifie personne.
- `concurrency` par ID de Release : deux exécutions simultanées pour la même Release ne s'envoient pas en parallèle.

## Fichiers

| Fichier | Rôle |
|---------|------|
| `.github/workflows/generate-version-migration.yml` | Ajout du job `notify-discord` |
| `.github/scripts/discord_release_notify.py` | Récupération, construction, envoi |
| `.github/scripts/test_discord_release_notify.py` | Tests unitaires (aucun envoi réel) |
| `wiki/Discord-Release-Notifications.md` | Cette page |

`.github/` est exclu de l'archive de release (`export-ignore`).

## Configurer le secret `DISCORD_WEBHOOK_URL`

1. Discord : **Paramètres du salon → Intégrations → Webhooks → Nouveau webhook**, puis **Copier l'URL du webhook**.
   Utilisez l'URL telle quelle, **sans** le suffixe `/github` : le message est construit par le workflow.
2. GitHub : **Settings → Secrets and variables → Actions → New repository secret**.
   - Name : `DISCORD_WEBHOOK_URL`
   - Secret : l'URL du webhook

   Ou en ligne de commande (la valeur est demandée de façon masquée) :

   ```bash
   gh secret set DISCORD_WEBHOOK_URL
   ```

Le nom et l'avatar affichés sur Discord sont ceux du webhook, configurés côté Discord.

## Publier une Release

1. Mettre à jour `RELEASE_NOTES.md`.
2. GitHub : **Releases → Draft a new release**, choisir ou créer le tag (`v1.0.0`), coller les notes dans la description.
3. Cocher **Set as a pre-release** si besoin.
4. **Publish release**.

| Action | Notification |
|--------|--------------|
| Publier une Release | Oui |
| Publier une Pre-release | Oui |
| Enregistrer un brouillon | Non |
| Pousser un tag seul | Non |
| Modifier une Release déjà publiée | Non |
| Passer une Pre-release en Release stable | Non (événement `released`, pas `published`) |
| Relancer le job à la main (*Re-run*) | Oui, nouvel envoi |

## Pre-releases

- Couleur orange (stable : vert).
- Icône 🧪 dans le titre (stable : 🚀).
- Champ **Type** : `Pre-release` (stable : `Stable`).

## Téléchargements

- Chaque asset attaché à la Release apparaît avec son nom, son lien direct et sa taille (`4,6 Mo`).
- Les noms contenant des espaces, parenthèses ou caractères Markdown sont échappés.
- Sans asset, la section **Fichiers** est omise. Les liens restent affichés : page de la Release, dépôt, sources `.zip` et `.tar.gz` du tag.
- Avec beaucoup d'assets, la liste est répartie sur plusieurs champs et embeds.

## Notes de version et limites Discord

- La description complète de la Release est envoyée, sans troncature.
- Adaptations Markdown : titres `####` à `######` en gras (Discord ne rend que `#` à `###`), images en liens, commentaires HTML retirés, sauts de ligne CRLF normalisés.
- Les notes sont découpées par lignes en blocs de 3 900 caractères (limite Discord : 4 096 par description). Un titre n'est jamais laissé seul en fin de bloc, et un bloc de code coupé est refermé puis rouvert.
- Les embeds sont regroupés en messages d'au plus 10 embeds et 6 000 caractères. Des notes longues produisent donc plusieurs messages consécutifs.
- Description vide : *Aucune note de version.*

## Exemple de notification

Release `v1.0.0-beta6` (pre-release, notes de `RELEASE_NOTES.md`, 5 500 caractères) :

```
Message 1
┌ [avatar] auteur ─────────────────────────────── (orange)
│ 🧪 hlstatsx-community-edition-laravel — 1.0.0-beta6   (lien vers la Release)
│ This release adds a hit-location view on player profiles, …
│ ## Highlights
│ - Player profiles show where the player's shots land …
│ … (jusqu'à « Admin panel »)
│ 🏷️ Version `v1.0.0-beta6`  📦 Type Pre-release  📅 Publication 15 décembre 2026 22:00
│ 👤 Auteur …                📁 Dépôt Royal-Multi-Gamers/hlstatsx-community-edition-laravel
└───────────────────────────────────────────────────────
┌ 📝 Notes de version (2/2) ───────────────────── (orange)
│ ## Database
│ - New migration `2026_12_15_000001_convert_myisam_tables_to_innodb` …
│ ## Upgrade notes …
└───────────────────────────────────────────────────────
Message 2
┌ 📥 Téléchargements ──────────────────────────── (orange)
│ Fichiers
│ hlstatsx-ce-v1.0.0-beta6.zip — 4,6 Mo
│ 🔗 Liens
│ Page de la Release • Dépôt GitHub • Sources (zip) • Sources (tar.gz)
│ Royal Multi Gamers • 15/12/2026 22:00
└───────────────────────────────────────────────────────
```

La date utilise le format Discord `<t:…:f>` : chaque membre la voit dans son fuseau horaire.

## Tests

Les tests n'envoient rien à Discord (le réseau est simulé) :

```bash
python -m unittest discover -s .github/scripts -v
```

Ils couvrent : Release stable, Pre-release, description vide, description longue, ligne très longue, blocs de code coupés, plusieurs assets, 120 assets, aucun asset, caractères spéciaux et emojis, mentions neutralisées, erreurs HTTP (400, 404, 429, 502), erreurs réseau, brouillon ignoré, secret manquant.

Aperçu local du JSON envoyé, sans envoi :

```bash
python .github/scripts/discord_release_notify.py --dry-run chemin/vers/event.json
```

`event.json` a la forme d'un événement GitHub `release` : `{"release": {...}, "repository": {"full_name": "owner/repo"}}`.

## Dépannage

Les erreurs apparaissent dans **Actions → Generate Version Migration → notify-discord → Send Discord notification**.

| Message | Cause | Solution |
|---------|-------|----------|
| `DISCORD_WEBHOOK_URL is not set` | Secret absent | Créer le secret (voir plus haut) |
| `is not a Discord webhook URL` | URL invalide ou copiée partiellement | Recopier l'URL depuis Discord |
| `must be a classic webhook, without the /github…` | URL avec suffixe `/github` ou `/slack` | Retirer le suffixe |
| `HTTP 401` / `HTTP 404 Unknown Webhook` | Webhook supprimé ou régénéré | Créer un webhook et mettre à jour le secret |
| `HTTP 400 Invalid Form Body` | Payload refusé par Discord (le détail est affiché) | Ouvrir une issue avec le message ; tester avec `--dry-run` |
| `Discord rate limit, retrying` | HTTP 429 | Automatique : attente du délai `retry_after`, jusqu'à 4 tentatives |
| `Discord HTTP 5xx, retrying` / `Network error` | Discord indisponible | Automatique (4 tentatives), sinon relancer le job plus tard |
| `Could not re-read the release from the API` (warning) | API GitHub indisponible | Sans gravité : le payload de l'événement est utilisé, les assets ajoutés après publication peuvent manquer |

Si le webhook a été exposé (log, capture, message), régénérez-le dans Discord puis mettez à jour le secret.

---

← [Accueil](Home)
