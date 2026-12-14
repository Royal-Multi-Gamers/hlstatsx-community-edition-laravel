# Graph Report - hlstatsx-community-edition-laravel  (2026-12-14)

## Corpus Check
- 391 files · ~4,650,869 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1434 nodes · 2279 edges · 290 communities (245 shown, 45 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 93 edges (avg confidence: 0.8)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `6ccf0e69`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- AdminActionController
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
- AccountController
- Admin Routes Docs
- Clan
- admin.php
- User
- README & Project Docs
- Closure
- Illuminate\Database\Eloquent\Model
- InstallController
- AdminUpdateController
- ThemeService
- Services
- Award
- LegacyRedirectController.php
- Game
- AppServiceProvider.php
- AdminRankController
- AdminRibbonController
- AdminRoleController
- VoiceCommController
- GeoIPService
- AdminClanTagController
- cache.php
- AdminTeamController
- Home.md
- Commandes HLStatsX
- Système de Thèmes
- LiveController.php
- Illuminate\Database\Eloquent\Builder
- AdminVoiceCommController
- require-dev
- Configuration
- Installation
- ChatController.php
- keywords
- require
- SitemapController.php
- Illuminate\Http\RedirectResponse
- Overlay In-game
- AdminAdminUserController
- Pest.php
- HlstatsAdminProvider.php
- AdminDashboardController
- AdminAuthController
- API
- Player
- Illuminate\Http\Request
- profile/edit.blade.php
- app.js
- AccountController.php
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
- Illuminate\Database\Eloquent\Relations\HasMany
- MapController.php
- config
- AdminHostGroupController
- psr-4
- Illuminate\View\View
- autoload-dev
- extra
- ConfirmAccountDeletion.php
- Admin

## God Nodes (most connected - your core abstractions)
1. `Controller` - 120 edges
2. `Game` - 64 edges
3. `Player` - 53 edges
4. `Server` - 48 edges
5. `StatsService` - 43 edges
6. `User` - 30 edges
7. `Page` - 23 edges
8. `ThemeService` - 23 edges
9. `PlayerSignatureService` - 22 edges
10. `Panneau Admin` - 22 edges

## Surprising Connections (you probably didn't know these)
- `SteamSyncCommand` --references--> `SteamService`  [EXTRACTED]
  app/Console/Commands/SteamSyncCommand.php → app/Services/SteamService.php
- `AdminActionController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminActionController.php → app/Http/Controllers/Controller.php
- `AdminAdminUserController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminAdminUserController.php → app/Http/Controllers/Controller.php
- `AdminAuthController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminAuthController.php → app/Http/Controllers/Controller.php
- `AdminAwardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/AdminAwardController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (290 total, 45 thin omitted)

### Community 1 - "install.sql"
Cohesion: 0.04
Nodes (56): `geoLiteCity_Blocks`, `geoLiteCity_Location`, `hlstats_Actions`, `hlstats_Awards`, `hlstats_Clans`, `hlstats_ClanTags`, `hlstats_Countries`, `hlstats_Events_Admin` (+48 more)

### Community 2 - "3. theme.json reference"
Cohesion: 0.09
Nodes (22): 1. How it works, 2. File layout, 3.10 `charts`, 3.1 `meta`, 3.2 `colors` - base palette, 3.3 `colors` - status and data, 3.4 `colors` - components, 3.5 `typography` (+14 more)

### Community 3 - "composer.json"
Cohesion: 0.20
Nodes (9): description, license, minimum-stability, name, prefer-stable, $schema, suggest, ext-gd (+1 more)

### Community 4 - "Page"
Cohesion: 0.06
Nodes (10): AdminOptionsController, AdminPageController, Collection, Option, Page, UserFactory, up(), Illuminate\Database\Eloquent\Factories\Factory (+2 more)

### Community 5 - "StatsService"
Cohesion: 0.18
Nodes (3): StatsService, Illuminate\Contracts\Pagination\LengthAwarePaginator, Illuminate\Pagination\LengthAwarePaginator

### Community 7 - "Controller"
Cohesion: 0.09
Nodes (9): EmailVerificationNotificationController, Controller, ActionController, BanController, PageController, RoleController, SearchController, WeaponController (+1 more)

### Community 8 - "Server"
Cohesion: 0.07
Nodes (7): CheckServersCommand, AdminServerConfigController, AdminServerController, ServerController, Server, ServerConfig, ServerStatusService

### Community 9 - "LoginRequest"
Cohesion: 0.17
Nodes (4): ProfileController, LoginRequest, ProfileUpdateRequest, Illuminate\Foundation\Http\FormRequest

### Community 10 - "Frontend Routes Docs"
Cohesion: 0.07
Nodes (30): Accueil — `/`, Actions — `/actions`, Aide — `/help`, Armes — `/weapons`, Awards — `/awards`, Bans — `/bans`, Cas particuliers, Changement de langue — `/language/{locale}` (+22 more)

### Community 11 - "NPM Frontend Stack"
Cohesion: 0.07
Nodes (28): alpinejs, chart.js, concurrently, @fontsource-variable/inter, laravel-vite-plugin, leaflet, dependencies, alpinejs (+20 more)

### Community 12 - "scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 14 - "Admin Routes Docs"
Cohesion: 0.09
Nodes (22): Actions — `/admin/actions`, Armes — `/admin/weapons`, Awards — `/admin/awards`, Bannissements — `/admin/bans`, Clans — `/admin/clans`, Config serveur — `/admin/server-configs`, Connexion, Dashboard — `/admin` (+14 more)

### Community 15 - "Clan"
Cohesion: 0.19
Nodes (3): AdminClanController, ClanController, Clan

### Community 16 - "admin.php"
Cohesion: 0.14
Nodes (3): AdminBanController, Ban, AdminService

### Community 17 - "User"
Cohesion: 0.11
Nodes (10): User, DatabaseSeeder, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Seeder, Illuminate\Notifications\Notifiable, Illuminate\Support\Facades\Notification (+2 more)

### Community 18 - "README & Project Docs"
Cohesion: 0.11
Nodes (18): About Laravel, Admin Panel, Agentic Development, Artisan Commands, Code of Conduct, Contributing, Database Note, HLStatsX Community Edition — Laravel 13 Rebase (+10 more)

### Community 19 - "Closure"
Cohesion: 0.20
Nodes (7): EnsureNotInstalled, EnsureSteamUserAuthenticated, EnsureSuperAdmin, SetLocale, SyncSteamAdmin, Closure, Symfony\Component\HttpFoundation\Response

### Community 20 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.11
Nodes (9): ClanMember, Country, EventAction, EventConnect, EventKill, PlayerMap, PlayerWeapon, Illuminate\Database\Eloquent\Model (+1 more)

### Community 22 - "AdminUpdateController"
Cohesion: 0.09
Nodes (9): CheckUpdateCommand, ComputeAwardsCommand, DebugCustomQueryCommand, PruneEventsCommand, SteamSyncCommand, UpdatePlayerGeoIpCommand, AdminUpdateController, Illuminate\Console\Command (+1 more)

### Community 23 - "ThemeService"
Cohesion: 0.07
Nodes (6): AdminThemeController, HomeController, PlayerController, SteamService, ThemeService, Illuminate\Http\UploadedFile

### Community 24 - "Services"
Cohesion: 0.15
Nodes (12): `AdminService`, Architecture, Authentification, `GeoIPService`, Internationalisation, Modèles Eloquent, `ServerStatusService`, Services (+4 more)

### Community 27 - "Game"
Cohesion: 0.23
Nodes (3): AdminGameController, Game, Carbon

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

### Community 40 - "LiveController.php"
Cohesion: 0.19
Nodes (4): ChartController, LiveController, LiveFeedController, Illuminate\Http\JsonResponse

### Community 43 - "require-dev"
Cohesion: 0.20
Nodes (10): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+2 more)

### Community 45 - "Configuration"
Cohesion: 0.22
Nodes (9): Application, Base de données, Configuration, GeoIP (MaxMind), Mail (optionnel), Optimisation en production, Options du site, Redis (cache & sessions) (+1 more)

### Community 46 - "Installation"
Cohesion: 0.20
Nodes (9): Extensions PHP, Installation, Installation, Migration de mot de passe admin, Mises à jour, Planificateur cron, Prérequis, Serveur de développement (+1 more)

### Community 48 - "keywords"
Cohesion: 0.67
Nodes (3): keywords, framework, laravel

### Community 50 - "require"
Cohesion: 0.25
Nodes (8): require, geoip2/geoip2, guzzlehttp/guzzle, laravel/framework, laravel/tinker, php, predis/predis, stevebauman/location

### Community 51 - "SitemapController.php"
Cohesion: 0.15
Nodes (5): AdminWeaponController, PlayerSignatureController, SitemapController, Weapon, Illuminate\Http\Response

### Community 52 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.12
Nodes (8): AuthenticatedSessionController, ConfirmablePasswordController, PasswordController, PasswordResetLinkController, RegisteredUserController, VerifyEmailController, Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Http\RedirectResponse

### Community 53 - "Overlay In-game"
Cohesion: 0.29
Nodes (6): Exemple de configuration serveur (CSGO/CSS), Layout, Overlay In-game, Page `statsme` — `/ingame/statsme`, Paramètres communs, Routes disponibles

### Community 57 - "HlstatsAdminProvider.php"
Cohesion: 0.60
Nodes (3): HlstatsAdminProvider, Illuminate\Auth\EloquentUserProvider, Illuminate\Contracts\Auth\Authenticatable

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
Nodes (30): destroy(), escapeHtml(), fetch(), go(), hiddenPlayers(), init(), input(), loadLeaflet() (+22 more)

### Community 83 - "Generate Version Migration workflow"
Cohesion: 0.67
Nodes (3): Generate Version Migration workflow, Release zip archive (git archive + public/build), webapp_version migration (hlstats_Options)

### Community 277 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 279 - "psr-4"
Cohesion: 0.29
Nodes (7): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\, app/helpers.php

### Community 280 - "Illuminate\View\View"
Cohesion: 0.18
Nodes (6): EmailVerificationPromptController, NewPasswordController, AppLayout, GuestLayout, Illuminate\View\Component, Illuminate\View\View

### Community 281 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 282 - "extra"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

### Community 288 - "ConfirmAccountDeletion.php"
Cohesion: 0.38
Nodes (3): ConfirmAccountDeletion, Illuminate\Notifications\Messages\MailMessage, Illuminate\Notifications\Notification

## Knowledge Gaps
- **281 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+276 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **45 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Controller` connect `Controller` to `AdminActionController`, `Page`, `Server`, `LoginRequest`, `AccountController`, `Clan`, `admin.php`, `MapController.php`, `InstallController`, `AdminHostGroupController`, `ThemeService`, `AdminUpdateController`, `Award`, `Illuminate\View\View`, `Game`, `LegacyRedirectController.php`, `AdminRankController`, `AdminRibbonController`, `AdminRoleController`, `VoiceCommController`, `GeoIPService`, `AdminClanTagController`, `cache.php`, `AdminTeamController`, `LiveController.php`, `AdminVoiceCommController`, `ChatController.php`, `SitemapController.php`, `Illuminate\Http\RedirectResponse`, `AdminAdminUserController`, `AdminDashboardController`, `AdminAuthController`, `Player`, `Illuminate\Http\Request`, `AccountController.php`?**
  _High betweenness centrality (0.107) - this node is a cross-community bridge._
- **Why does `Player` connect `Player` to `AccountController.php`, `cache.php`, `StatsService`, `Controller`, `LiveController.php`, `Illuminate\Database\Eloquent\Builder`, `AccountController`, `Clan`, `admin.php`, `Illuminate\Database\Eloquent\Relations\HasMany`, `SitemapController.php`, `Illuminate\Database\Eloquent\Model`, `AdminUpdateController`, `ThemeService`, `AdminDashboardController`?**
  _High betweenness centrality (0.033) - this node is a cross-community bridge._
- **Why does `Game` connect `Game` to `AdminActionController`, `Page`, `Controller`, `Server`, `Clan`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Illuminate\Database\Eloquent\Model`, `AdminUpdateController`, `ThemeService`, `Award`, `AdminRankController`, `AdminRibbonController`, `AdminRoleController`, `GeoIPService`, `cache.php`, `AdminTeamController`, `Illuminate\Database\Eloquent\Builder`, `AdminDashboardController`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.029) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _281 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `install.sql` be split into smaller, more focused modules?**
  _Cohesion score 0.03508771929824561 - nodes in this community are weakly interconnected._
- **Should `3. theme.json reference` be split into smaller, more focused modules?**
  _Cohesion score 0.08695652173913043 - nodes in this community are weakly interconnected._
- **Should `Page` be split into smaller, more focused modules?**
  _Cohesion score 0.06280193236714976 - nodes in this community are weakly interconnected._