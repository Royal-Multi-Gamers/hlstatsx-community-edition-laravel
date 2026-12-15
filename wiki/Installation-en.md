# Installation

[🇫🇷 Français](Installation) · 🇬🇧 English

Installing the Laravel frontend at the repository root, using the web wizard `/install`, then deploying to production and updating.

## Prerequisites

| Software | Minimum version |
|----------|------------------|
| PHP | 8.3 |
| Composer | 2.x |
| Node.js | 20.19+ (Vite 8 requirement) |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Redis | Optional (cache/sessions) |

The installation wizard verifies prerequisites at step 0: PHP 8.3, extensions `pdo_mysql`, `mbstring`, `openssl`, `ctype`, `fileinfo`, `tokenizer`, `xml`, writable `storage`, `bootstrap/cache` directories and `.env` file, presence of `database/install.sql`.

The **GD extension compiled with FreeType** is optional: without it, `/players/{id}/signature.png` returns `503` and the rest of the site works.

```bash
# Debian / Ubuntu
sudo apt install php8.3-gd && sudo systemctl reload php8.3-fpm

# Verification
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

Then open `https://your-site/install` and follow the wizard:

| Step | Role |
|-------|------|
| 0 | Prerequisite verification |
| 1 | Database settings (written to `.env`) |
| 2 | Import of the `database/install.sql` schema (or "skip" if daemon tables already exist) |
| 3 | Laravel migrations (`migrate --force`) |
| 4 | Superadmin account creation, then `optimize:clear` |

> [!NOTE]
> An existing HLStatsX database (populated by the Perl daemon) can be reused: skip step 2. The migrations only add daemon-compatible elements.

### Locking the wizard

`/install` is locked (404) as soon as one of these cases is true: `APP_INSTALLED=true`, presence of the `storage/framework/installed` file (written at the end of step 4), or at least one account in `hlstats_Admins`.

> [!IMPORTANT]
> Still add `APP_INSTALLED=true` to `.env` in production: it is an extra protection, and it is essential if you install without going through the wizard (no admin account), because `/install` remains accessible without authentication.

```bash
echo "APP_INSTALLED=true" >> .env
php artisan config:clear
```

Verification: `curl -o /dev/null -w '%{http_code}' https://your-site/install` must return `404`.

### Production deployment

```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan optimize
```

With `APP_DEBUG=false` in `.env` (see [Configuration](Configuration-en)).

## Cron scheduler

```cron
* * * * * cd /var/www/hlstatsx && php artisan schedule:run >> /dev/null 2>&1
```

Scheduled tasks are detailed in [Artisan Commands](Artisan-Commands-en).

## Update

From `/admin/update` (built-in update, which runs migrations and caches), or manually:

```bash
# 1. Replace files with those from the release (keeping .env)
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm run build
php artisan optimize:clear && php artisan optimize
```

> [!WARNING]
> Back up the database before migrating. Some releases modify existing tables (for example the MyISAM to InnoDB conversion in 1.0.0-beta6, which locks each table during conversion: stop the daemon during the operation).

Each release includes a migration that updates the `version` key in `hlstats_Options`, compared by the admin dashboard to the latest GitHub release.

## Admin password migration

An old `hlstats_Users` account (MD5) can be converted to bcrypt via `/admin/migrate-password`. An admin account can also be linked to a Steam account (SteamID64): see [Admin Panel](Admin-Panel-en).

## Development

```bash
php artisan serve   # Terminal 1
npm run dev         # Terminal 2 (Vite, hot reload)
```

## Post-installation verification

| URL | Expected |
|-----|---------|
| `/` | Home with global statistics |
| `/players` | Player ranking |
| `/admin/login` | Admin authentication |

← [Home](Home-en)
