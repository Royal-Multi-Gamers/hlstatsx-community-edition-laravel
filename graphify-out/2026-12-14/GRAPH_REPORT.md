# Graph Report - hlstatsx-community-edition-laravel  (2026-12-14)

## Corpus Check
- 390 files · ~4,649,984 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1428 nodes · 2267 edges · 288 communities (245 shown, 43 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 93 edges (avg confidence: 0.8)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `8e9a4d2d`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Game
- install.sql
- 3. theme.json reference
- composer.json
- Page
- StatsService
- PlayerSignatureService
- Controller
- Server
- LoginRequest
- Frontend Routes Docs
- NPM Frontend Stack
- scripts
- Illuminate\Http\RedirectResponse
- Admin Routes Docs
- Illuminate\Database\Eloquent\Model
- Ban
- User
- README & Project Docs
- Closure
- Illuminate\Database\Eloquent\Relations\BelongsTo
- InstallController
- AdminUpdateController
- ThemeService
- Services
- Award
- Clan
- Illuminate\Database\Eloquent\Builder
- AppServiceProvider.php
- AdminPlayerController
- AdminActionController
- AdminRankController
- VoiceCommController
- GeoIPService
- AdminClanTagController
- cache.php
- AdminRibbonController
- Home.md
- Commandes HLStatsX
- Système de Thèmes
- ServerConfig
- admin.php
- AdminVoiceCommController
- require-dev
- Configuration
- Installation
- AdminRoleController
- AdminDashboardController
- require
- AdminTeamController
- Illuminate\View\View
- Overlay In-game
- AdminAdminUserController
- Pest.php
- HlstatsAdminProvider.php
- setup
- AdminAuthController
- API
- .redirect
- Illuminate\Http\Request
- profile/edit.blade.php
- app.js
- ServerController
- Generate Version Migration workflow
- actions/create.blade.php
- actions/edit.blade.php
- awards/create.blade.php
- awards/edit.blade.php
- pages/create.blade.php
- pages/edit.blade.php
- ranks/create.blade.php
- ranks/edit.blade.php
- ribbons/create.blade.php
- ribbons/edit.blade.php
- roles/create.blade.php
- roles/edit.blade.php
- teams/create.blade.php
- teams/edit.blade.php
- components.layout.search-results
- awards.blade.php
- chat.blade.php
- events.blade.php
- sessions.blade.php
- Player
- SitemapController.php
- config
- AdminHostGroupController
- psr-4
- SteamAuthController.php
- autoload-dev
- extra
- test

## God Nodes (most connected - your core abstractions)
1. `Controller` - 120 edges
2. `Game` - 64 edges
3. `Player` - 53 edges
4. `Server` - 48 edges
5. `StatsService` - 41 edges
6. `User` - 30 edges
7. `Page` - 23 edges
8. `ThemeService` - 23 edges
9. `PlayerSignatureService` - 22 edges
10. `Panneau Admin` - 22 edges

## Surprising Connections (you probably didn't know these)
- `AdminActionController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminActionController.php → app/Http/Controllers/Controller.php
- `AdminAdminUserController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminAdminUserController.php → app/Http/Controllers/Controller.php
- `AdminAuthController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminAuthController.php → app/Http/Controllers/Controller.php
- `AdminAwardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminAwardController.php → app/Http/Controllers/Controller.php
- `AdminBanController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminBanController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (288 total, 43 thin omitted)

### Community 1 - "install.sql"
Cohesion: 0.04
Nodes (56): `geoLiteCity_Blocks`, `geoLiteCity_Location`, `hlstats_Actions`, `hlstats_Awards`, `hlstats_Clans`, `hlstats_ClanTags`, `hlstats_Countries`, `hlstats_Events_Admin` (+48 more)

### Community 2 - "3. theme.json reference"
Cohesion: 0.09
Nodes (22): 1. How it works, 2. File layout, 3.10 `charts`, 3.1 `meta`, 3.2 `colors` - base palette, 3.3 `colors` - status and data, 3.4 `colors` - components, 3.5 `typography` (+14 more)

### Community 3 - "composer.json"
Cohesion: 0.15
Nodes (12): description, keywords, license, minimum-stability, name, prefer-stable, $schema, suggest (+4 more)

### Community 4 - "Page"
Cohesion: 0.06
Nodes (11): AdminOptionsController, AdminPageController, PageController, Collection, Option, Page, UserFactory, up() (+3 more)

### Community 5 - "StatsService"
Cohesion: 0.12
Nodes (7): ChartController, LiveController, LiveFeedController, StatsService, Illuminate\Contracts\Pagination\LengthAwarePaginator, Illuminate\Http\JsonResponse, Illuminate\Pagination\LengthAwarePaginator

### Community 6 - "PlayerSignatureService"
Cohesion: 0.20
Nodes (3): PlayerSignatureController, PlayerSignatureService, GdImage

### Community 7 - "Controller"
Cohesion: 0.09
Nodes (9): Controller, ActionController, BanController, ChatController, MapController, RoleController, SearchController, WeaponController (+1 more)

### Community 8 - "Server"
Cohesion: 0.19
Nodes (3): CheckServersCommand, Server, ServerStatusService

### Community 9 - "LoginRequest"
Cohesion: 0.13
Nodes (5): AuthenticatedSessionController, ProfileController, LoginRequest, ProfileUpdateRequest, Illuminate\Foundation\Http\FormRequest

### Community 10 - "Frontend Routes Docs"
Cohesion: 0.07
Nodes (30): Accueil — `/`, Actions — `/actions`, Aide — `/help`, Armes — `/weapons`, Awards — `/awards`, Bans — `/bans`, Cas particuliers, Changement de langue — `/language/{locale}` (+22 more)

### Community 11 - "NPM Frontend Stack"
Cohesion: 0.07
Nodes (28): alpinejs, chart.js, concurrently, @fontsource-variable/inter, laravel-vite-plugin, leaflet, dependencies, alpinejs (+20 more)

### Community 12 - "scripts"
Cohesion: 0.13
Nodes (15): scripts, dev, post-autoload-dump, post-create-project-cmd, post-update-cmd, pre-package-uninstall, Composer\\Config::disableProcessTimeout, Illuminate\\Foundation\\ComposerScripts::postAutoloadDump (+7 more)

### Community 13 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.16
Nodes (6): EmailVerificationNotificationController, PasswordController, VerifyEmailController, AccountController, Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Http\RedirectResponse

### Community 14 - "Admin Routes Docs"
Cohesion: 0.09
Nodes (22): Actions — `/admin/actions`, Armes — `/admin/weapons`, Awards — `/admin/awards`, Bannissements — `/admin/bans`, Clans — `/admin/clans`, Config serveur — `/admin/server-configs`, Connexion, Dashboard — `/admin` (+14 more)

### Community 15 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.16
Nodes (5): ClanMember, Country, EventChat, PlayerMap, Illuminate\Database\Eloquent\Model

### Community 16 - "Ban"
Cohesion: 0.17
Nodes (3): AdminBanController, Ban, AdminService

### Community 17 - "User"
Cohesion: 0.06
Nodes (16): SteamAuthController, Admin, User, ConfirmAccountDeletion, DatabaseSeeder, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Eloquent\Factories\HasFactory (+8 more)

### Community 18 - "README & Project Docs"
Cohesion: 0.11
Nodes (18): About Laravel, Admin Panel, Agentic Development, Artisan Commands, Code of Conduct, Contributing, Database Note, HLStatsX Community Edition — Laravel 13 Rebase (+10 more)

### Community 19 - "Closure"
Cohesion: 0.20
Nodes (7): EnsureNotInstalled, EnsureSteamUserAuthenticated, EnsureSuperAdmin, SetLocale, SyncSteamAdmin, Closure, Symfony\Component\HttpFoundation\Response

### Community 20 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.14
Nodes (5): EventAction, EventConnect, EventKill, PlayerWeapon, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 22 - "AdminUpdateController"
Cohesion: 0.11
Nodes (7): CheckUpdateCommand, DebugCustomQueryCommand, PruneEventsCommand, UpdatePlayerGeoIpCommand, AdminUpdateController, Illuminate\Console\Command, Symfony\Component\HttpFoundation\StreamedResponse

### Community 23 - "ThemeService"
Cohesion: 0.06
Nodes (7): SteamSyncCommand, AdminThemeController, HomeController, PlayerController, SteamService, ThemeService, Illuminate\Http\UploadedFile

### Community 24 - "Services"
Cohesion: 0.15
Nodes (12): `AdminService`, Architecture, Authentification, `GeoIPService`, Internationalisation, Modèles Eloquent, `ServerStatusService`, Services (+4 more)

### Community 25 - "Award"
Cohesion: 0.16
Nodes (3): ComputeAwardsCommand, AdminAwardController, Award

### Community 26 - "Clan"
Cohesion: 0.17
Nodes (3): AdminClanController, ClanController, Clan

### Community 28 - "AppServiceProvider.php"
Cohesion: 0.16
Nodes (5): PhpMailTransport, AppServiceProvider, Illuminate\Support\ServiceProvider, Symfony\Component\Mailer\SentMessage, Symfony\Component\Mailer\Transport\AbstractTransport

### Community 33 - "GeoIPService"
Cohesion: 0.18
Nodes (5): GameController, GeoIPService, Carbon\Carbon, Position, Stevebauman\Location\Position

### Community 37 - "Home.md"
Cohesion: 0.24
Nodes (4): HLStatsX Community Edition — Laravel 13 Rebase, Pages du wiki, Principe fondamental, Stack technique

### Community 38 - "Commandes HLStatsX"
Cohesion: 0.20
Nodes (9): Commandes Artisan & Planificateur, Commandes HLStatsX, Commandes Laravel utiles, `hlstats:check-servers`, `hlstats:compute-awards`, `hlstats:prune-events`, `hlstats:steam-sync`, `location:update` (+1 more)

### Community 39 - "Système de Thèmes"
Cohesion: 0.20
Nodes (10): Application du thème, Créer un thème custom, Export, Import, Import / Export ZIP, Référence des variables CSS, Structure d'un `theme.json`, Système de Thèmes (+2 more)

### Community 43 - "require-dev"
Cohesion: 0.20
Nodes (10): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+2 more)

### Community 45 - "Configuration"
Cohesion: 0.22
Nodes (9): Application, Base de données, Configuration, GeoIP (MaxMind), Mail (optionnel), Optimisation en production, Options du site, Redis (cache & sessions) (+1 more)

### Community 46 - "Installation"
Cohesion: 0.20
Nodes (9): Extensions PHP, Installation, Installation, Migration de mot de passe admin, Mises à jour, Planificateur cron, Prérequis, Serveur de développement (+1 more)

### Community 50 - "require"
Cohesion: 0.25
Nodes (8): require, geoip2/geoip2, guzzlehttp/guzzle, laravel/framework, laravel/tinker, php, predis/predis, stevebauman/location

### Community 52 - "Illuminate\View\View"
Cohesion: 0.10
Nodes (9): ConfirmablePasswordController, EmailVerificationPromptController, NewPasswordController, PasswordResetLinkController, RegisteredUserController, AppLayout, GuestLayout, Illuminate\View\Component (+1 more)

### Community 53 - "Overlay In-game"
Cohesion: 0.29
Nodes (6): Exemple de configuration serveur (CSGO/CSS), Layout, Overlay In-game, Page `statsme` — `/ingame/statsme`, Paramètres communs, Routes disponibles

### Community 57 - "HlstatsAdminProvider.php"
Cohesion: 0.60
Nodes (3): HlstatsAdminProvider, Illuminate\Auth\EloquentUserProvider, Illuminate\Contracts\Auth\Authenticatable

### Community 58 - "setup"
Cohesion: 0.25
Nodes (8): post-root-package-install, setup, composer install, npm install --ignore-scripts, npm run build, @php artisan key:generate, @php artisan migrate --force, @php -r \"file_exists('.env') || copy('.env.example', '.env');\

### Community 60 - "API"
Cohesion: 0.40
Nodes (5): API, Graphique d'activité — `GET /api/v1/chart/activity/{serverId}`, Live Feed — `GET /api/v1/live-feed`, Marqueurs de carte — `GET /api/v1/map/markers`, Statut d'un serveur — `GET /servers/{id}/status`

### Community 62 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (5): AdminToolsController, AwardController, CountryController, IngameController, Illuminate\Http\Request

### Community 63 - "profile/edit.blade.php"
Cohesion: 0.50
Nodes (3): profile.partials.delete-user-form, profile.partials.update-password-form, profile.partials.update-profile-information-form

### Community 64 - "app.js"
Cohesion: 0.10
Nodes (27): destroy(), escapeHtml(), fetch(), go(), init(), input(), loadLeaflet(), PALETTE (+19 more)

### Community 83 - "Generate Version Migration workflow"
Cohesion: 0.67
Nodes (3): Generate Version Migration workflow, Release zip archive (git archive + public/build), webapp_version migration (hlstats_Options)

### Community 274 - "SitemapController.php"
Cohesion: 0.14
Nodes (6): AdminWeaponController, SitemapController, GameMap, Weapon, Carbon, Illuminate\Http\Response

### Community 277 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 279 - "psr-4"
Cohesion: 0.29
Nodes (7): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\, app/helpers.php

### Community 281 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 282 - "extra"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

### Community 283 - "test"
Cohesion: 0.67
Nodes (3): test, @php artisan config:clear --ansi @no_additional_args, @php artisan test

## Knowledge Gaps
- **281 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+276 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **43 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Controller` connect `Controller` to `Game`, `Page`, `StatsService`, `PlayerSignatureService`, `LoginRequest`, `Illuminate\Http\RedirectResponse`, `Ban`, `User`, `SitemapController.php`, `InstallController`, `AdminHostGroupController`, `ThemeService`, `AdminUpdateController`, `Award`, `Clan`, `SteamAuthController.php`, `AdminPlayerController`, `AdminActionController`, `AdminRankController`, `VoiceCommController`, `GeoIPService`, `AdminClanTagController`, `AdminRibbonController`, `ServerConfig`, `admin.php`, `AdminVoiceCommController`, `AdminRoleController`, `AdminDashboardController`, `AdminTeamController`, `Illuminate\View\View`, `AdminAdminUserController`, `AdminAuthController`, `.redirect`, `Illuminate\Http\Request`, `ServerController`?**
  _High betweenness centrality (0.104) - this node is a cross-community bridge._
- **Why does `Player` connect `Player` to `cache.php`, `StatsService`, `Controller`, `Illuminate\Http\RedirectResponse`, `Illuminate\Database\Eloquent\Model`, `AdminDashboardController`, `User`, `SitemapController.php`, `Ban`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ThemeService`, `SteamAuthController.php`, `Award`, `Clan`, `AdminPlayerController`?**
  _High betweenness centrality (0.034) - this node is a cross-community bridge._
- **Why does `Game` connect `Game` to `Page`, `Server`, `Illuminate\Database\Eloquent\Model`, `Player`, `SitemapController.php`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `AdminUpdateController`, `ThemeService`, `Award`, `Clan`, `Illuminate\Database\Eloquent\Builder`, `AdminActionController`, `AdminRankController`, `GeoIPService`, `cache.php`, `AdminRibbonController`, `admin.php`, `AdminRoleController`, `AdminDashboardController`, `AdminTeamController`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.030) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _281 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `install.sql` be split into smaller, more focused modules?**
  _Cohesion score 0.03508771929824561 - nodes in this community are weakly interconnected._
- **Should `3. theme.json reference` be split into smaller, more focused modules?**
  _Cohesion score 0.08695652173913043 - nodes in this community are weakly interconnected._
- **Should `Page` be split into smaller, more focused modules?**
  _Cohesion score 0.06105457909343201 - nodes in this community are weakly interconnected._