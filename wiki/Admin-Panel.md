# Panneau Admin

🇫🇷 Français · [🇬🇧 English](Admin-Panel-en)

Le panneau d'administration est accessible à `/admin`. Il utilise le guard `admin` (table `hlstats_Admins`) et un layout commun : barre latérale groupée, en-tête de page avec boutons d'action, formulaires en cartes. Sur mobile, le menu devient un tiroir. L'interface est traduite en anglais et en français.

## Connexion

| Route | Rôle |
|-------|------|
| `GET/POST /admin/login` | Connexion par identifiant et mot de passe |
| `GET/POST /admin/migrate-password` | Migration d'un ancien compte `hlstats_Users` (mot de passe MD5) vers bcrypt |
| `POST /admin/logout` | Déconnexion |

Un admin peut aussi se connecter avec Steam : son SteamID64 est enregistré sur son entrée `hlstats_Admins` (voir [Utilisateurs admin](#utilisateurs-admin)). Le bouton « Link my Steam account » de la barre latérale lie le compte Steam d'un admin déjà connecté.

## Niveaux d'accès

| Niveau | Accès |
|--------|-------|
| Super admin (`accessLevel = superadmin`) | Toutes les sections |
| Admin (`accessLevel = admin`) | Sections « Contenu », « Données de jeu » et les sections de configuration non réservées |

> [!WARNING]
> Les sections marquées **super admin** ci-dessous (options, comptes admin, pages, thèmes, outils, mise à jour) agissent sur toute l'installation : thème injecté sur chaque page, outils destructifs, mise à jour du code. Elles sont masquées de la barre latérale et refusées côté serveur aux autres admins.

## Sections

La barre latérale regroupe les entrées comme suit.

### Contenu

| Section | URL | Actions |
|---------|-----|---------|
| Joueurs | `/admin/players` | Liste, édition (pseudo, clan, skill, flag, `hideranking`), suppression, remise à zéro du skill, fusion de deux profils |
| Clans | `/admin/clans` | Liste, édition, suppression |
| Serveurs | `/admin/servers` | CRUD complet (IP, port, nom, jeu, adresse publique, RCON) |
| Jeux | `/admin/games` | CRUD et duplication d'un jeu |
| Armes | `/admin/weapons` | Édition (nom, modificateur de dommages), suppression |
| Bans | `/admin/bans` | Liste, création (SteamID, raison, durée), levée d'un ban |
| Serveurs vocaux | `/admin/voicecomm` | CRUD des serveurs TeamSpeak 3 et Discord affichés sur [`/voicecomm`](Frontend-Pages) |

> [!NOTE]
> Dans le formulaire d'un serveur, le mot de passe RCON n'est jamais réaffiché. Laissez le champ vide pour le conserver, ou cochez « Remove the RCON password » pour l'effacer.

### Données de jeu

| Section | URL | Rôle |
|---------|-----|------|
| Grades | `/admin/ranks` | Grades attribués selon le nombre de kills |
| Équipes | `/admin/teams` | Équipes en jeu (nom, couleur, ordre), utilisées pour grouper les joueurs en direct |
| Rôles | `/admin/roles` | Rôles en jeu |
| Actions | `/admin/actions` | Actions bonus et skill associé |
| Awards | `/admin/awards` | Prix : type `W` (arme), `1` (action joueur), `2` (action joueur contre joueur) |
| Rubans | `/admin/ribbons` | Rubans (succès visuels) |

### Configuration

| Section | URL | Accès | Rôle |
|---------|-----|-------|------|
| Options | `/admin/options` | super admin | Options globales de `hlstats_Options` (nom du site, liens, navigation, colonnes des awards, région de la carte, etc.) |
| Utilisateurs admin | `/admin/admin-users` | super admin | Comptes admin |
| Pages | `/admin/pages` | super admin | Pages éditables (voir ci-dessous) |
| Tags de clan | `/admin/clan-tags` | admin | Motifs de détection automatique du clan dans les pseudos |
| Groupes d'hôtes | `/admin/host-groups` | admin | Regroupement d'IP sous un nom logique |
| Config serveur | `/admin/server-config` | admin | Paramètres propres à un serveur, avec « populate defaults » |

#### Utilisateurs admin

Création et édition d'un compte (`hlstats_Users` + `hlstats_Admins`). Le niveau choisi est synchronisé vers `hlstats_Admins`, que lit le guard :

| Niveau | Effet |
|--------|-------|
| `100` (Administrator) | Super admin |
| `80` (Restricted) | Admin standard |
| `0` (No Access) | L'entrée `hlstats_Admins` est supprimée : plus d'accès au panneau |

Un SteamID64 (format `7656119XXXXXXXXXX`) peut être renseigné pour la connexion Steam ; un compte Steam-only n'a pas besoin de mot de passe. Un mot de passe fait au moins 12 caractères.

#### Pages

Pages de contenu stockées dans `hlstats_Pages` (une ligne par `slug` et langue) : politique de confidentialité (`/privacy`), cookies (`/cookies`), mentions légales (`/legal`) et pages personnalisées (`/pages/{slug}`). Chaque page a un titre, un corps, une langue, un ordre, un état publié et une option d'affichage dans le pied de page. Si la langue du visiteur n'existe pas, le site retombe sur l'anglais.

### Système

| Section | URL | Accès | Rôle |
|---------|-----|-------|------|
| Thèmes | `/admin/themes` | super admin | Thème actif du site, voir [Themes](Themes) |
| Outils | `/admin/tools` | super admin | Voir ci-dessous |
| Mise à jour | `/admin/update` | super admin | Mise à jour depuis la dernière release GitHub |

#### Outils

| Outil | Effet |
|-------|-------|
| Optimiser la base | `OPTIMIZE TABLE` sur les tables principales |
| Reset d'un jeu | Remet à zéro les statistiques d'un jeu et supprime ses événements ; confirmation en tapant `RESET` |
| Supprimer les joueurs inactifs | Voir l'alerte ci-dessous ; confirmation en tapant `DELETE` |
| Reset complet ou partiel | Efface les données choisies, globalement ou pour un jeu |
| Reset des collations | Convertit tables et colonnes en `utf8mb4_unicode_ci` (utile après une migration depuis HLstats(X)) |

Les mots de confirmation sont acceptés en anglais et dans la langue active de l'interface.

> [!WARNING]
> « Supprimer les joueurs inactifs » ne retire que les joueurs à **0 kill, 0 mort et 0 temps de jeu** (les joueurs de modes sans kills, comme zombie escape, sont conservés) et nettoie leurs lignes dans 24 tables liées (noms, identifiants uniques, historique, awards, rubans, événements). Les bans et les liens de comptes (`hlstats_Users`, `users`) sont conservés. L'opération tourne en transaction, par lots de 1 000 joueurs. Sauvegardez la base avant tout outil destructif.

#### Mise à jour

L'écran suit en direct les étapes : téléchargement de la release, extraction, copie des fichiers, migrations de base, `composer install`, reconstruction des caches. `.env`, `storage`, `.git`, `vendor`, `node_modules` et `public/storage` ne sont jamais écrasés.

## Tableau de bord — `/admin`

Tuiles de statistiques (joueurs, clans, serveurs, jeux, kills totaux, bans actifs), bandeau de version avec lien vers la mise à jour quand une release est disponible, graphiques de kills et de connexions (période au choix) et classement des jeux.

---

← [Accueil](Home)
