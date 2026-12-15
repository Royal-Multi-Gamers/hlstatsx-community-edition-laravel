# Overlay In-game

🇫🇷 Français · [🇬🇧 English](Ingame-Overlay-en)

L'interface in-game affiche des statistiques dans le MOTD ou le navigateur intégré des serveurs de jeu, grâce à des pages HTML minimalistes. Toutes les routes sont préfixées par `/ingame/` et publiques.

## Routes

| URL | Contenu |
|-----|---------|
| `/ingame/players` | Top 20 joueurs (pseudo, kills, deaths, skill) |
| `/ingame/clans` | Top 20 clans |
| `/ingame/maps` | Top 20 maps (kills) |
| `/ingame/servers` | Serveurs (nom, map, joueurs) |
| `/ingame/weapons` | Top 20 armes (kills, headshots) |
| `/ingame/statsme` | Statistiques d'un joueur |
| `/ingame/motd` | Top 10 joueurs, pour le message du jour |

## Paramètres

| Paramètre | Pages | Description |
|-----------|-------|-------------|
| `game` | toutes | Code de jeu, par exemple `?game=cstrike` |
| `pid` | `statsme` | Identifiant du joueur (`playerId`) |
| `steamid` | `statsme` | Identifiant unique du joueur (`hlstats_PlayerUniqueIds`), filtré par `game` s'il est fourni |

`statsme` affiche le nom, les kills, les deaths, le ratio K/D, le skill et les headshots, avec un lien vers le profil complet. Sans `pid` ni `steamid` correspondant, la page indique « Player not found ».

## Layout

Le layout `components/layouts/ingame.blade.php` reste volontairement léger : CSS en ligne, aucun JavaScript, colonnes numériques alignées à droite (`.num`). Il convient aux navigateurs embarqués des jeux Source.

## Exemples

```text
http://stats.example.com/ingame/motd?game=cstrike
http://stats.example.com/ingame/statsme?game=cstrike&steamid=<uniqueId>
```

> [!NOTE]
> Où renseigner ces URLs côté serveur de jeu ou plugin HLStatsX dépend de votre configuration ; ce point n'est pas géré par ce dépôt.

> [!TIP]
> `/ingame/` est exclu de l'indexation par `robots.txt` (voir [Frontend-Pages](Frontend-Pages)).

---

← [Accueil](Home)
