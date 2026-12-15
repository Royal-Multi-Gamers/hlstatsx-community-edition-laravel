# Installation

🇫🇷 Français · [🇬🇧 English](Installation-en)

Installation du frontend Laravel à la racine du dépôt, avec l'assistant web `/install`, puis mise en production et mises à jour.

## Prérequis

| Logiciel | Version minimale |
|----------|------------------|
| PHP | 8.3 |
| Composer | 2.x |
| Node.js | 20.19+ (exigence de Vite 8) |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Redis | Optionnel (cache/sessions) |

L'assistant d'installation vérifie les prérequis à l'étape 0 : PHP 8.3, extensions `pdo_mysql`, `mbstring`, `openssl`, `ctype`, `fileinfo`, `tokenizer`, `xml`, dossiers `storage`, `bootstrap/cache` et fichier `.env` accessibles en écriture, présence de `database/install.sql`.

L'extension **GD compilée avec FreeType** est optionnelle : sans elle, `/players/{id}/signature.png` répond `503` et le reste du site fonctionne.

```bash
# Debian / Ubuntu
sudo apt install php8.3-gd && sudo systemctl reload php8.3-fpm

# Vérification
php -r "var_dump(extension_loaded('gd'), gd_info()['FreeType Support']);"
```

## Installation

```bash
git clone https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel.git
cd hlstatsx-community-edition-laravel

composer install --no-dev --optimize-autoloader
npm install && npm run build

cp .env.example .env
php artisan key:generate
```

Ouvrez ensuite `https://votre-site/install` et suivez l'assistant :

| Étape | Rôle |
|-------|------|
| 0 | Vérification des prérequis |
| 1 | Paramètres de la base de données (écrits dans `.env`) |
| 2 | Import du schéma `database/install.sql` (ou « ignorer » si les tables du daemon existent déjà) |
| 3 | Migrations Laravel (`migrate --force`) |
| 4 | Création du compte superadmin, puis `optimize:clear` |

> [!NOTE]
> Une base HLStatsX existante (alimentée par le daemon Perl) peut être réutilisée : ignorez l'étape 2. Les migrations ajoutent uniquement des éléments compatibles avec le daemon.

### Sceller l'assistant

`/install` se verrouille (404) dès que l'un de ces cas est vrai : `APP_INSTALLED=true`, présence du fichier `storage/framework/installed` (écrit à la fin de l'étape 4), ou au moins un compte dans `hlstats_Admins`.

> [!IMPORTANT]
> Ajoutez quand même `APP_INSTALLED=true` dans `.env` en production : c'est une protection supplémentaire, et elle est indispensable si vous installez sans passer par l'assistant (sans compte admin), car `/install` reste alors accessible sans authentification.

```bash
echo "APP_INSTALLED=true" >> .env
php artisan config:clear
```

Vérification : `curl -o /dev/null -w '%{http_code}' https://votre-site/install` doit répondre `404`.

### Mise en production

```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan optimize
```

Avec `APP_DEBUG=false` dans `.env` (voir [Configuration](Configuration)).

## Planificateur cron

```cron
* * * * * cd /var/www/hlstatsx && php artisan schedule:run >> /dev/null 2>&1
```

Les tâches planifiées sont détaillées dans [Commandes Artisan](Artisan-Commands).

## Mise à jour

Depuis `/admin/update` (mise à jour intégrée, qui lance les migrations et les caches), ou manuellement :

```bash
# 1. Remplacer les fichiers par ceux de la release (en conservant .env)
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm run build
php artisan optimize:clear && php artisan optimize
```

> [!WARNING]
> Sauvegardez la base avant de migrer. Certaines releases modifient des tables existantes (par exemple la conversion MyISAM vers InnoDB de la 1.0.0-beta6, qui verrouille chaque table pendant sa conversion : arrêtez le daemon pendant l'opération).

Chaque release inclut une migration qui met à jour la clé `version` de `hlstats_Options`, comparée par le tableau de bord admin à la dernière release GitHub.

## Migration des mots de passe admin

Un ancien compte `hlstats_Users` (MD5) peut être converti en bcrypt via `/admin/migrate-password`. Un compte admin peut aussi être lié à un compte Steam (SteamID64) : voir [Panneau Admin](Admin-Panel).

## Développement

```bash
php artisan serve   # Terminal 1
npm run dev         # Terminal 2 (Vite, rechargement à chaud)
```

## Vérification post-installation

| URL | Attendu |
|-----|---------|
| `/` | Accueil avec statistiques globales |
| `/players` | Classement des joueurs |
| `/admin/login` | Authentification admin |

← [Accueil](Home)
