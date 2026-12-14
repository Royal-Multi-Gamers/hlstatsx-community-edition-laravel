# Graph Report - hlstatsx-community-edition-laravel  (2026-12-13)

## Corpus Check
- 388 files · ~4,648,219 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1430 nodes · 2282 edges · 280 communities (230 shown, 50 thin omitted)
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
- SteamService
- Frontend Routes Docs
- NPM Frontend Stack
- Composer Scripts
- AccountController
- Admin Routes Docs
- ChatController.php
- AdminService
- User
- README & Project Docs
- Closure
- Illuminate\Database\Eloquent\Model
- GeoIPService
- AdminUpdateController
- ThemeService
- Services
- Award
- Clan
- Player
- AppServiceProvider.php
- Illuminate\Console\Command
- AdminActionController
- AdminRankController
- VoiceCommController
- cache.php
- AdminClanTagController
- SitemapController.php
- AdminRibbonController
- Home.md
- Commandes HLStatsX
- Système de Thèmes
- admin.php
- ServerStatusService
- AdminVoiceCommController
- AdminDashboardController
- Configuration
- Installation
- AdminRoleController
- ServerConfig
- AdminTeamController
- Illuminate\Http\RedirectResponse
- Overlay In-game
- AdminAdminUserController
- Pest.php
- HlstatsAdminProvider.php
- PlayerController
- AdminAuthController
- API
- PlayerSignatureController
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
- header.blade.php
- awards.blade.php
- chat.blade.php
- events.blade.php
- sessions.blade.php
- Illuminate\Database\Eloquent\Relations\HasMany
- MapController.php
- SteamAuthController.php
- AdminHostGroupController
- EmailVerificationNotificationController.php

## God Nodes (most connected - your core abstractions)
1. `Controller` - 122 edges
2. `Game` - 64 edges
3. `Player` - 53 edges
4. `Server` - 48 edges
5. `StatsService` - 41 edges
6. `User` - 30 edges
7. `ThemeService` - 26 edges
8. `Page` - 23 edges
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

## Communities (280 total, 50 thin omitted)

### Community 1 - "install.sql"
Cohesion: 0.04
Nodes (56): `geoLiteCity_Blocks`, `geoLiteCity_Location`, `hlstats_Actions`, `hlstats_Awards`, `hlstats_Clans`, `hlstats_ClanTags`, `hlstats_Countries`, `hlstats_Events_Admin` (+48 more)

### Community 2 - "3. theme.json reference"
Cohesion: 0.08
Nodes (23): 1. How it works, 2. File layout, 3.10 `charts`, 3.1 `meta`, 3.2 `colors` - base palette, 3.3 `colors` - status and data, 3.4 `colors` - components, 3.5 `typography` (+15 more)

### Community 3 - "composer.json"
Cohesion: 0.04
Nodes (48): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+40 more)

### Community 4 - "Page"
Cohesion: 0.06
Nodes (11): AdminOptionsController, AdminPageController, PageController, Collection, Option, Page, UserFactory, up() (+3 more)

### Community 5 - "StatsService"
Cohesion: 0.10
Nodes (8): ChartController, LiveController, LiveFeedController, ThemeController, StatsService, Illuminate\Contracts\Pagination\LengthAwarePaginator, Illuminate\Http\JsonResponse, Illuminate\Pagination\LengthAwarePaginator

### Community 7 - "Controller"
Cohesion: 0.11
Nodes (7): Controller, ActionController, BanController, RoleController, SearchController, WeaponController, LocaleController

### Community 10 - "Frontend Routes Docs"
Cohesion: 0.07
Nodes (30): Accueil — `/`, Actions — `/actions`, Aide — `/help`, Armes — `/weapons`, Awards — `/awards`, Bans — `/bans`, Cas particuliers, Changement de langue — `/language/{locale}` (+22 more)

### Community 11 - "NPM Frontend Stack"
Cohesion: 0.07
Nodes (28): alpinejs, chart.js, concurrently, @fontsource-variable/inter, laravel-vite-plugin, leaflet, dependencies, alpinejs (+20 more)

### Community 12 - "Composer Scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 13 - "AccountController"
Cohesion: 0.18
Nodes (3): VerifyEmailController, AccountController, Illuminate\Foundation\Auth\EmailVerificationRequest

### Community 14 - "Admin Routes Docs"
Cohesion: 0.09
Nodes (22): Actions — `/admin/actions`, Armes — `/admin/weapons`, Awards — `/admin/awards`, Bannissements — `/admin/bans`, Clans — `/admin/clans`, Config serveur — `/admin/server-configs`, Connexion, Dashboard — `/admin` (+14 more)

### Community 16 - "AdminService"
Cohesion: 0.16
Nodes (3): AdminBanController, AdminPlayerController, AdminService

### Community 17 - "User"
Cohesion: 0.05
Nodes (19): SteamAuthController, LoginRequest, ProfileUpdateRequest, Admin, User, ConfirmAccountDeletion, DatabaseSeeder, Illuminate\Contracts\Auth\MustVerifyEmail (+11 more)

### Community 18 - "README & Project Docs"
Cohesion: 0.11
Nodes (18): About Laravel, Admin Panel, Agentic Development, Artisan Commands, Code of Conduct, Contributing, Database Note, HLStatsX Community Edition — Laravel 13 Rebase (+10 more)

### Community 19 - "Closure"
Cohesion: 0.20
Nodes (7): EnsureNotInstalled, EnsureSteamUserAuthenticated, EnsureSuperAdmin, SetLocale, SyncSteamAdmin, Closure, Symfony\Component\HttpFoundation\Response

### Community 20 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.11
Nodes (9): ClanMember, Country, EventAction, EventConnect, EventKill, PlayerMap, PlayerWeapon, Illuminate\Database\Eloquent\Model (+1 more)

### Community 21 - "GeoIPService"
Cohesion: 0.17
Nodes (5): GameController, GeoIPService, Carbon\Carbon, Position, Stevebauman\Location\Position

### Community 22 - "AdminUpdateController"
Cohesion: 0.11
Nodes (3): AdminUpdateController, InstallController, Symfony\Component\HttpFoundation\StreamedResponse

### Community 23 - "ThemeService"
Cohesion: 0.12
Nodes (3): AdminThemeController, ThemeService, Illuminate\Http\UploadedFile

### Community 24 - "Services"
Cohesion: 0.15
Nodes (12): `AdminService`, Architecture, Authentification, `GeoIPService`, Internationalisation, Modèles Eloquent, `ServerStatusService`, Services (+4 more)

### Community 26 - "Clan"
Cohesion: 0.25
Nodes (3): AdminClanController, ClanController, Clan

### Community 28 - "AppServiceProvider.php"
Cohesion: 0.16
Nodes (5): PhpMailTransport, AppServiceProvider, Illuminate\Support\ServiceProvider, Symfony\Component\Mailer\SentMessage, Symfony\Component\Mailer\Transport\AbstractTransport

### Community 29 - "Illuminate\Console\Command"
Cohesion: 0.13
Nodes (7): CheckUpdateCommand, ComputeAwardsCommand, DebugCustomQueryCommand, PruneEventsCommand, SteamSyncCommand, UpdatePlayerGeoIpCommand, Illuminate\Console\Command

### Community 35 - "SitemapController.php"
Cohesion: 0.16
Nodes (5): AdminWeaponController, SitemapController, Weapon, Carbon, Illuminate\Http\Response

### Community 37 - "Home.md"
Cohesion: 0.24
Nodes (4): HLStatsX Community Edition — Laravel 13 Rebase, Pages du wiki, Principe fondamental, Stack technique

### Community 38 - "Commandes HLStatsX"
Cohesion: 0.20
Nodes (9): Commandes Artisan & Planificateur, Commandes HLStatsX, Commandes Laravel utiles, `hlstats:check-servers`, `hlstats:compute-awards`, `hlstats:prune-events`, `hlstats:steam-sync`, `location:update` (+1 more)

### Community 39 - "Système de Thèmes"
Cohesion: 0.20
Nodes (10): Application du thème, Créer un thème custom, Export, Import, Import / Export ZIP, Référence des variables CSS, Structure d'un `theme.json`, Système de Thèmes (+2 more)

### Community 45 - "Configuration"
Cohesion: 0.22
Nodes (9): Application, Base de données, Configuration, GeoIP (MaxMind), Mail (optionnel), Optimisation en production, Options du site, Redis (cache & sessions) (+1 more)

### Community 46 - "Installation"
Cohesion: 0.20
Nodes (9): Extensions PHP, Installation, Installation, Migration de mot de passe admin, Mises à jour, Planificateur cron, Prérequis, Serveur de développement (+1 more)

### Community 52 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.09
Nodes (13): AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationPromptController, NewPasswordController, PasswordController, PasswordResetLinkController, RegisteredUserController, ProfileController (+5 more)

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
Nodes (28): apply(), destroy(), escapeHtml(), fetch(), go(), init(), input(), loadLeaflet() (+20 more)

### Community 83 - "Generate Version Migration workflow"
Cohesion: 0.67
Nodes (3): Generate Version Migration workflow, Release zip archive (git archive + public/build), webapp_version migration (hlstats_Options)

## Knowledge Gaps
- **282 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+277 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **50 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Controller` connect `Controller` to `Game`, `Page`, `StatsService`, `Server`, `SteamService`, `AccountController`, `ChatController.php`, `AdminService`, `User`, `MapController.php`, `GeoIPService`, `AdminHostGroupController`, `ThemeService`, `AdminUpdateController`, `Award`, `Clan`, `EmailVerificationNotificationController.php`, `SteamAuthController.php`, `AdminActionController`, `AdminRankController`, `VoiceCommController`, `AdminClanTagController`, `SitemapController.php`, `AdminRibbonController`, `admin.php`, `AdminVoiceCommController`, `AdminDashboardController`, `AdminRoleController`, `ServerConfig`, `AdminTeamController`, `Illuminate\Http\RedirectResponse`, `AdminAdminUserController`, `PlayerController`, `AdminAuthController`, `PlayerSignatureController`, `Illuminate\Http\Request`, `ServerController`?**
  _High betweenness centrality (0.113) - this node is a cross-community bridge._
- **Why does `Player` connect `Player` to `cache.php`, `SitemapController.php`, `StatsService`, `Controller`, `admin.php`, `SteamService`, `AdminDashboardController`, `AccountController`, `AdminService`, `User`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Illuminate\Database\Eloquent\Model`, `SteamAuthController.php`, `Clan`, `Illuminate\Console\Command`?**
  _High betweenness centrality (0.036) - this node is a cross-community bridge._
- **Why does `Game` connect `Game` to `Page`, `Controller`, `Server`, `SteamService`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Illuminate\Database\Eloquent\Model`, `GeoIPService`, `Award`, `Player`, `Illuminate\Console\Command`, `AdminActionController`, `AdminRankController`, `cache.php`, `SitemapController.php`, `AdminRibbonController`, `admin.php`, `ServerStatusService`, `AdminDashboardController`, `AdminRoleController`, `AdminTeamController`, `PlayerController`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.027) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _282 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `install.sql` be split into smaller, more focused modules?**
  _Cohesion score 0.03508771929824561 - nodes in this community are weakly interconnected._
- **Should `3. theme.json reference` be split into smaller, more focused modules?**
  _Cohesion score 0.08333333333333333 - nodes in this community are weakly interconnected._
- **Should `composer.json` be split into smaller, more focused modules?**
  _Cohesion score 0.04081632653061224 - nodes in this community are weakly interconnected._