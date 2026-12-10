# Graph Report - hlstatsx-community-edition-laravel  (2026-12-10)

## Corpus Check
- 376 files · ~4,634,051 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1332 nodes · 2105 edges · 271 communities (231 shown, 40 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 86 edges (avg confidence: 0.79)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `5e43cbfa`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Server
- AdminActionController
- install.sql
- ThemeService
- composer.json
- User
- Controller
- Illuminate\Http\RedirectResponse
- Page
- PlayerSignatureService
- Pages Frontend
- devDependencies
- scripts
- GeoIPService
- Panneau Admin
- StatsService
- Award
- Closure
- HLStatsX Community Edition — Laravel 13 Rebase
- AccountController
- AdminUpdateController
- Illuminate\Database\Eloquent\Relations\BelongsTo
- SitemapController.php
- InstallController
- cache.php
- Services
- Clan
- Player
- VoiceCommController
- SteamService
- Illuminate\Database\Eloquent\Model
- Illuminate\Database\Eloquent\Builder
- AdminClanTagController
- PlayerController
- Home.md
- Commandes HLStatsX
- Installation
- Système de Thèmes
- AdminVoiceCommController
- Game
- Configuration
- AdminAdminUserController
- AdminAuthController
- AdminDashboardController
- MapController.php
- ChatController.php
- Illuminate\View\Component
- Overlay In-game
- AdminRankController
- AdminRibbonController
- AdminRoleController
- Pest.php
- HlstatsAdminProvider.php
- AdminTeamController
- API
- ProfileController.php
- profile/edit.blade.php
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
- EventKill
- Illuminate\Http\Request
- Ban
- AppServiceProvider.php
- AdminHostGroupController
- HomeController

## God Nodes (most connected - your core abstractions)
1. `Controller` - 118 edges
2. `Game` - 59 edges
3. `Player` - 49 edges
4. `Server` - 44 edges
5. `StatsService` - 35 edges
6. `User` - 30 edges
7. `ThemeService` - 23 edges
8. `Page` - 22 edges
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

## Communities (271 total, 40 thin omitted)

### Community 0 - "Server"
Cohesion: 0.08
Nodes (7): CheckServersCommand, AdminServerConfigController, AdminServerController, ServerController, Server, ServerConfig, ServerStatusService

### Community 2 - "install.sql"
Cohesion: 0.04
Nodes (56): `geoLiteCity_Blocks`, `geoLiteCity_Location`, `hlstats_Actions`, `hlstats_Awards`, `hlstats_Clans`, `hlstats_ClanTags`, `hlstats_Countries`, `hlstats_Events_Admin` (+48 more)

### Community 3 - "ThemeService"
Cohesion: 0.11
Nodes (3): AdminThemeController, ThemeService, Illuminate\Http\UploadedFile

### Community 4 - "composer.json"
Cohesion: 0.04
Nodes (48): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+40 more)

### Community 5 - "User"
Cohesion: 0.05
Nodes (18): SteamAuthController, LoginRequest, Admin, User, ConfirmAccountDeletion, DatabaseSeeder, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Console\Seeds\WithoutModelEvents (+10 more)

### Community 6 - "Controller"
Cohesion: 0.09
Nodes (9): Controller, ActionController, BanController, LegacyRedirectController, PlayerSignatureController, RoleController, SearchController, WeaponController (+1 more)

### Community 7 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.11
Nodes (10): AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController, NewPasswordController, PasswordController, PasswordResetLinkController, RegisteredUserController (+2 more)

### Community 8 - "Page"
Cohesion: 0.07
Nodes (10): AdminOptionsController, AdminPageController, PageController, Option, Page, UserFactory, up(), Illuminate\Database\Eloquent\Factories\Factory (+2 more)

### Community 10 - "Pages Frontend"
Cohesion: 0.07
Nodes (30): Accueil — `/`, Actions — `/actions`, Aide — `/help`, Armes — `/weapons`, Awards — `/awards`, Bans — `/bans`, Cas particuliers, Changement de langue — `/language/{locale}` (+22 more)

### Community 11 - "devDependencies"
Cohesion: 0.07
Nodes (28): alpinejs, chart.js, concurrently, @fontsource-variable/inter, laravel-vite-plugin, leaflet, dependencies, alpinejs (+20 more)

### Community 12 - "scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 13 - "GeoIPService"
Cohesion: 0.17
Nodes (5): GameController, GeoIPService, Carbon\Carbon, Position, Stevebauman\Location\Position

### Community 14 - "Panneau Admin"
Cohesion: 0.09
Nodes (22): Actions — `/admin/actions`, Armes — `/admin/weapons`, Awards — `/admin/awards`, Bannissements — `/admin/bans`, Clans — `/admin/clans`, Config serveur — `/admin/server-configs`, Connexion, Dashboard — `/admin` (+14 more)

### Community 15 - "StatsService"
Cohesion: 0.15
Nodes (6): ChartController, LiveFeedController, StatsService, Illuminate\Contracts\Pagination\LengthAwarePaginator, Illuminate\Http\JsonResponse, Illuminate\Pagination\LengthAwarePaginator

### Community 17 - "Closure"
Cohesion: 0.23
Nodes (6): EnsureNotInstalled, EnsureSteamUserAuthenticated, EnsureSuperAdmin, SetLocale, Closure, Symfony\Component\HttpFoundation\Response

### Community 18 - "HLStatsX Community Edition — Laravel 13 Rebase"
Cohesion: 0.11
Nodes (18): About Laravel, Admin Panel, Agentic Development, Artisan Commands, Code of Conduct, Contributing, Database Note, HLStatsX Community Edition — Laravel 13 Rebase (+10 more)

### Community 19 - "AccountController"
Cohesion: 0.18
Nodes (3): VerifyEmailController, AccountController, Illuminate\Foundation\Auth\EmailVerificationRequest

### Community 20 - "AdminUpdateController"
Cohesion: 0.10
Nodes (8): CheckUpdateCommand, ComputeAwardsCommand, DebugCustomQueryCommand, PruneEventsCommand, UpdatePlayerGeoIpCommand, AdminUpdateController, Illuminate\Console\Command, Symfony\Component\HttpFoundation\StreamedResponse

### Community 21 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.20
Nodes (4): EventAction, EventConnect, PlayerMap, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 22 - "SitemapController.php"
Cohesion: 0.20
Nodes (4): AdminWeaponController, SitemapController, Weapon, Illuminate\Http\Response

### Community 25 - "Services"
Cohesion: 0.15
Nodes (12): `AdminService`, Architecture, Authentification, `GeoIPService`, Internationalisation, Modèles Eloquent, `ServerStatusService`, Services (+4 more)

### Community 26 - "Clan"
Cohesion: 0.21
Nodes (3): AdminClanController, ClanController, Clan

### Community 27 - "Player"
Cohesion: 0.12
Nodes (4): AdminBanController, AdminPlayerController, Player, AdminService

### Community 30 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.24
Nodes (4): ClanMember, Country, PlayerWeapon, Illuminate\Database\Eloquent\Model

### Community 34 - "Home.md"
Cohesion: 0.24
Nodes (4): HLStatsX Community Edition — Laravel 13 Rebase, Pages du wiki, Principe fondamental, Stack technique

### Community 35 - "Commandes HLStatsX"
Cohesion: 0.20
Nodes (9): Commandes Artisan & Planificateur, Commandes HLStatsX, Commandes Laravel utiles, `hlstats:check-servers`, `hlstats:compute-awards`, `hlstats:prune-events`, `hlstats:steam-sync`, `location:update` (+1 more)

### Community 36 - "Installation"
Cohesion: 0.20
Nodes (9): Extensions PHP, Installation, Installation, Migration de mot de passe admin, Mises à jour, Planificateur cron, Prérequis, Serveur de développement (+1 more)

### Community 37 - "Système de Thèmes"
Cohesion: 0.20
Nodes (10): Application du thème, Créer un thème custom, Export, Import, Import / Export ZIP, Référence des variables CSS, Structure d'un `theme.json`, Système de Thèmes (+2 more)

### Community 39 - "Game"
Cohesion: 0.15
Nodes (3): AdminGameController, Game, Illuminate\Database\Eloquent\Relations\HasMany

### Community 40 - "Configuration"
Cohesion: 0.22
Nodes (9): Application, Base de données, Configuration, GeoIP (MaxMind), Mail (optionnel), Optimisation en production, Options du site, Redis (cache & sessions) (+1 more)

### Community 46 - "Illuminate\View\Component"
Cohesion: 0.38
Nodes (3): AppLayout, GuestLayout, Illuminate\View\Component

### Community 47 - "Overlay In-game"
Cohesion: 0.29
Nodes (6): Exemple de configuration serveur (CSGO/CSS), Layout, Overlay In-game, Page `statsme` — `/ingame/statsme`, Paramètres communs, Routes disponibles

### Community 52 - "HlstatsAdminProvider.php"
Cohesion: 0.60
Nodes (3): HlstatsAdminProvider, Illuminate\Auth\EloquentUserProvider, Illuminate\Contracts\Auth\Authenticatable

### Community 54 - "API"
Cohesion: 0.40
Nodes (5): API, Graphique d'activité — `GET /api/v1/chart/activity/{serverId}`, Live Feed — `GET /api/v1/live-feed`, Marqueurs de carte — `GET /api/v1/map/markers`, Statut d'un serveur — `GET /servers/{id}/status`

### Community 56 - "profile/edit.blade.php"
Cohesion: 0.50
Nodes (3): profile.partials.delete-user-form, profile.partials.update-password-form, profile.partials.update-profile-information-form

### Community 265 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (5): AdminToolsController, AwardController, CountryController, IngameController, Illuminate\Http\Request

### Community 268 - "AppServiceProvider.php"
Cohesion: 0.16
Nodes (5): PhpMailTransport, AppServiceProvider, Illuminate\Support\ServiceProvider, Symfony\Component\Mailer\SentMessage, Symfony\Component\Mailer\Transport\AbstractTransport

## Knowledge Gaps
- **252 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+247 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **40 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Controller` connect `Controller` to `Server`, `AdminActionController`, `ThemeService`, `User`, `admin.php`, `Page`, `Illuminate\Http\Request`, `Illuminate\Http\RedirectResponse`, `Ban`, `AdminHostGroupController`, `GeoIPService`, `StatsService`, `Award`, `HomeController`, `AccountController`, `AdminUpdateController`, `SitemapController.php`, `InstallController`, `cache.php`, `Clan`, `Player`, `VoiceCommController`, `SteamService`, `AdminClanTagController`, `PlayerController`, `AdminVoiceCommController`, `Game`, `AdminAdminUserController`, `AdminAuthController`, `AdminDashboardController`, `MapController.php`, `ChatController.php`, `AdminRankController`, `AdminRibbonController`, `AdminRoleController`, `AdminTeamController`, `ProfileController.php`?**
  _High betweenness centrality (0.125) - this node is a cross-community bridge._
- **Why does `Player` connect `Player` to `User`, `Controller`, `admin.php`, `Game`, `Ban`, `AdminDashboardController`, `StatsService`, `AccountController`, `AdminUpdateController`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `SitemapController.php`, `cache.php`, `EventKill`, `Clan`, `SteamService`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Database\Eloquent\Builder`?**
  _High betweenness centrality (0.035) - this node is a cross-community bridge._
- **Why does `Game` connect `Game` to `Server`, `AdminActionController`, `Controller`, `admin.php`, `Illuminate\Http\Request`, `AdminDashboardController`, `GeoIPService`, `Award`, `AdminRankController`, `AdminRibbonController`, `AdminRoleController`, `AdminUpdateController`, `AdminTeamController`, `HomeController`, `cache.php`, `EventKill`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Database\Eloquent\Builder`?**
  _High betweenness centrality (0.035) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _252 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Server` be split into smaller, more focused modules?**
  _Cohesion score 0.07878787878787878 - nodes in this community are weakly interconnected._
- **Should `install.sql` be split into smaller, more focused modules?**
  _Cohesion score 0.03508771929824561 - nodes in this community are weakly interconnected._
- **Should `ThemeService` be split into smaller, more focused modules?**
  _Cohesion score 0.11462450592885376 - nodes in this community are weakly interconnected._