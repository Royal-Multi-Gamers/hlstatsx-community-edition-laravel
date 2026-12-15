# Pages Frontend

🇫🇷 Français · [🇬🇧 English](Frontend-Pages-en)

Le site public ne demande aucune authentification : seuls l'espace [Steam](#espace-steam) et le [panneau admin](Admin-Panel) en ont besoin. La navigation se fait sans rechargement de page (routeur SPA maison), Chart.js et Leaflet sont chargés à la demande, et l'interface est responsive jusqu'à 320 px.

> [!NOTE]
> Les routes ci-dessous sont celles de `routes/web.php`. Les endpoints JSON sont décrits dans [API](API) et l'overlay du MOTD dans [Ingame-Overlay](Ingame-Overlay).

## Vue d'ensemble

| Page | URL | Contenu |
|------|-----|---------|
| Accueil | `/` | Statistiques globales, serveurs en direct, activité récente, graphiques, top joueurs, jeux, carte mondiale, serveur vocal |
| Joueurs | `/players` | Classement général ou par jeu |
| Profil joueur | `/players/{id}` | Fiche complète (voir ci-dessous) |
| Clans | `/clans`, `/clans/{id}` | Classement et détail d'un clan |
| Serveurs | `/servers`, `/servers/{id}` | Liste, détail, joueurs connectés |
| Jeu | `/game/{code}` | Page dédiée à un jeu |
| Armes | `/weapons`, `/weapons/{code}` | Classement et top joueurs par arme |
| Maps | `/maps`, `/maps/{map}` | Classement et top joueurs par map |
| Chat | `/chat` | Messages en jeu, paginés, filtrables par jeu |
| Pays | `/countries`, `/countries/clans`, `/countries/clans/{flag}` | Classements par pays |
| Awards | `/awards`, `/awards/{id}/detail`, `/awards/rank/{id}`, `/awards/ribbon/{id}` | Prix, grades et rubans |
| Rôles | `/roles`, `/roles/{code}` | Rôles en jeu et leurs meilleurs joueurs |
| Actions | `/actions`, `/actions/{id}` | Actions bonus et leurs meilleurs joueurs |
| Bans | `/bans` | Liste publique des joueurs bannis |
| Serveurs vocaux | `/voicecomm` | Serveurs Discord, TeamSpeak et groupe Steam (`/voicecomm/discord/{id}`, `/voicecomm/teamspeak/{id}`, `/voicecomm/steam/{id}`) |
| Recherche | `/search` | Recherche globale |
| Aide | `/help` | Présentation, système de skill, commandes en jeu |
| Pages éditables | `/privacy`, `/cookies`, `/legal`, `/pages/{slug}` | Contenu géré dans [Admin → Pages](Admin-Panel#pages) |

Les nombres, durées et dates suivent la langue du visiteur (`en` ou `fr`).

## Joueurs

`/players` accepte les paramètres suivants :

| Paramètre | Description |
|-----------|-------------|
| `game` | Code de jeu (vide : tous les jeux, avec une colonne Jeu) |
| `search` | Recherche par pseudo |
| `sort` | `skill` (défaut), `kills`, `deaths`, `headshots`, `connection_time`, `kd_ratio`, `hs_percent`, `accuracy` |
| `country` | Code pays |
| `period` | `0` global (défaut), `1` hier, `2` dernier week-end, `3` 7 derniers jours, `4` 28 derniers jours |

Chaque ligne affiche l'avatar Steam du joueur (ou son initiale), pour le classement général comme par jeu ou serveur. Les avatars viennent de la table `hlstats_SteamProfiles`, alimentée par [`hlstats:steam-sync`](Artisan-Commands). Une carte des 500 meilleurs joueurs géolocalisés accompagne la liste.

### Profil joueur

`/players/{id}` affiche un en-tête (avatar, tuiles de statistiques) puis cinq onglets :

| Onglet | Contenu |
|--------|---------|
| Général | Profil, carte **Hitbox**, résumé des statistiques, tendance, signature forum, grades, awards, alias |
| Équipes et actions | Équipes choisies, actions, actions joueur contre joueur |
| Armes | Statistiques par arme |
| Maps et serveurs | Performances par map et par serveur |
| Killstats | Évolution du skill sur 30 jours, victimes et tueurs principaux |

La carte Hitbox est une silhouette dont chaque zone d'impact (tête, torse, ventre, bras, jambes) est teintée selon la part de tirs reçus, avec un tableau du nombre exact de touches. Elle lit `hlstats_Events_Statsme2`, toutes armes et tout l'historique confondus ; sans donnée, elle affiche « No data ».

Pages liées : `/players/{id}/events` (historique des frags), `/players/{id}/sessions`, `/players/{id}/awards`, `/players/{id}/chat`.

### Signature forum

`/players/{id}/signature.png` renvoie une image PNG 400×75 générée à la volée (GD + FreeType), destinée aux signatures de forum : logo du jeu, drapeau, pseudo (préfixé du tag de clan), rang, puis skill, kills, deaths, K:D, précision et % de headshots.

- Fond : `hlstatsimg/games/{game}/sig/{1..11}.png`, avec repli sur `hlstatsimg/sig/{1..11}.png`. Le numéro dérive du `playerId`, ou se force avec `?background=N` (`?bg=N` accepté, borné à 1-11).
- Réponse mise en cache 5 minutes côté serveur et côté client (`Cache-Control: public, max-age=300`).
- Le BBCode prêt à copier est affiché sur la fiche joueur.

> [!WARNING]
> L'extension PHP **GD compilée avec FreeType** est nécessaire. Sans elle, la route répond `503` et journalise une erreur explicite plutôt que de servir une image cassée.

## Clans, serveurs, armes, maps

- **Clans** : tri par `avg_skill` (défaut), `kills`, `deaths`, `headshots`, `members_count`, `total_connection_time`, `name`, `tag`. Le détail propose les onglets Membres, Armes, Maps, Équipes et Actions.
- **Serveurs** : cartes avec statut en ligne/hors-ligne et joueurs connectés groupés par équipe. Le détail ajoute un graphique d'activité Chart.js. `/servers/{id}/status` renvoie en JSON `online`, `act_players`, `max_players` et `act_map`.
- **Armes** et **Maps** : classements par kills et headshots ; le détail liste les meilleurs joueurs (frags, headshots, HPK).

## Espace Steam

| URL | Rôle |
|-----|------|
| `/auth/steam` | Lance la connexion Steam OpenID |
| `/account` | Espace du joueur connecté : e-mail du compte (confirmé par lien), mise à jour du profil, suppression du compte |

La suppression du compte passe par un lien signé envoyé par e-mail. Un administrateur connecté par mot de passe qui se connecte via Steam lie son compte Steam à son entrée admin (voir [Admin-Panel](Admin-Panel#utilisateurs-admin)).

## Redirection legacy — `/hlstats.php`

Les URLs de l'ancienne interface HLstatsX sont toujours indexées par Google et présentes dans les signatures de forum. Elles répondent donc en **301** (redirection permanente, pour que l'index se consolide sur la nouvelle URL) ou en **404** pour les modes supprimés, jamais par un renvoi vers l'accueil, que Search Console signale comme *soft 404* / « Page avec redirection ».

Le paramètre `mode` est insensible à la casse. Les paramètres `game`, `q`, `sort` et `country` sont conservés lors de la redirection.

### Pages de listing (301)

| `mode` | Destination |
|---|---|
| *(vide)*, `home`, `main`, `index` | `/` |
| `search` | `/search` |
| `players`, `top10` | `/players` |
| `clans` | `/clans` |
| `servers`, `livestats` | `/servers` |
| `weapons` | `/weapons` |
| `maps` | `/maps` |
| `actions` | `/actions` |
| `awards`, `ribbons` | `/awards` |
| `chat` | `/chat` |
| `countries` | `/countries` |
| `bans`, `cheaters` | `/bans` |
| `roles` | `/roles` |
| `help` | `/help` |

### Pages de détail (301)

| `mode` | Paramètre | Destination |
|---|---|---|
| `playerinfo`, `player` | `player` | `/players/{id}` |
| `claninfo`, `clan` | `clan` | `/clans/{id}` |
| `serverinfo`, `server` | `server` | `/servers/{id}` |
| `awardinfo` | `award` | `/awards/{id}/detail` |
| `weaponinfo`, `weapon` | `weapon` | `/weapons/{code}` |
| `roleinfo`, `role` | `role` | `/roles/{code}` |
| `mapinfo`, `map` | `map` | `/maps/{map}` |
| `gamepage`, `game` | `game` | `/game/{code}` |

Un identifiant absent, vide, non numérique ou négatif donne un **404**.

### Cas particuliers

- `mode=playersig&player={id}` n'est **pas** une redirection : il sert directement l'image de signature.
- Tout autre `mode` (`rss`, `trend`, `herotracker`, `statsme`…) répond **404**.

```text
/hlstats.php?mode=players&game=cstrike   →  301  /players?game=cstrike
/hlstats.php?mode=playerinfo&player=7212 →  301  /players/7212
/hlstats.php?mode=playersig&player=7212  →  200  image/png
/hlstats.php?mode=rss                    →  404
```

## Pages d'erreur

Vues personnalisées dans `resources/views/errors/`, toutes en `noindex` :

| Code | Vue | Rendu |
|---|---|---|
| 403 | `errors/403` | layout complet |
| 404 | `errors/404` | layout complet + champ de recherche |
| 410 | `errors/410` | layout complet |
| 419 | `errors/419` | layout complet |
| 429 | `errors/429` | layout complet |
| 500 | `errors/500` | **autonome** |
| 503 | `errors/503` | **autonome** |

> [!NOTE]
> Les pages 500 et 503 sont volontairement autonomes : elles n'utilisent ni la base de données, ni le cache, ni le manifeste Vite. Le layout principal interroge `hlstats_Options` via l'en-tête ; s'en servir ici déclencherait une seconde exception au moment où ces dépendances sont en panne.

## SEO et langue

- **`robots.txt`** est servi par `SitemapController@robots` (et non par un fichier statique) pour que la ligne `Sitemap:` porte une URL absolue. `/admin`, `/install`, `/account`, `/auth/`, `/api/` et `/ingame/` sont exclus ; `/hlstats.php` reste crawlable pour que Google constate les 301 et 404. Le plan du site est à `/sitemap.xml`.
- **Langue** : `POST /language/{locale}` bascule l'interface (`en` ou `fr`) et revient à la page précédente.

---

← [Accueil](Home)
