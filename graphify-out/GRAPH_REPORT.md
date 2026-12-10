# Graph Report - hlstatsx-community-edition-laravel  (2026-12-10)

## Corpus Check
- 377 files · ~4,634,228 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1335 nodes · 2114 edges · 270 communities (228 shown, 42 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 87 edges (avg confidence: 0.79)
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
- Option
- Panneau Admin
- StatsService
- Award
- Closure
- HLStatsX Community Edition — Laravel 13 Rebase
- AccountController
- AdminUpdateController
- Illuminate\Database\Eloquent\Model
- AdminThemeController
- InstallController
- Services
- Clan
- admin.php
- VoiceCommController
- SteamService
- PlayerSignatureController
- Player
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
- AdminPlayerController
- Illuminate\Http\Request
- SteamAuthController.php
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

## Communities (270 total, 42 thin omitted)

### Community 0 - "Server"
Cohesion: 0.08
Nodes (7): CheckServersCommand, AdminServerConfigController, AdminServerController, ServerController, Server, ServerConfig, ServerStatusService

### Community 2 - "install.sql"
Cohesion: 0.04
Nodes (56): `geoLiteCity_Blocks`, `geoLiteCity_Location`, `hlstats_Actions`, `hlstats_Awards`, `hlstats_Clans`, `hlstats_ClanTags`, `hlstats_Countries`, `hlstats_Events_Admin` (+48 more)

### Community 4 - "composer.json"
Cohesion: 0.04
Nodes (48): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+40 more)

### Community 5 - "User"
Cohesion: 0.05
Nodes (18): SteamAuthController, LoginRequest, Admin, User, ConfirmAccountDeletion, DatabaseSeeder, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Console\Seeds\WithoutModelEvents (+10 more)

### Community 6 - "Controller"
Cohesion: 0.10
Nodes (8): EmailVerificationPromptController, Controller, ActionController, BanController, RoleController, SearchController, WeaponController, LocaleController

### Community 7 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.11
Nodes (9): AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationNotificationController, NewPasswordController, PasswordController, PasswordResetLinkController, RegisteredUserController, Illuminate\Http\RedirectResponse (+1 more)

### Community 8 - "Page"
Cohesion: 0.06
Nodes (12): AdminPageController, AdminWeaponController, PageController, SitemapController, Page, Weapon, UserFactory, up() (+4 more)

### Community 10 - "Pages Frontend"
Cohesion: 0.07
Nodes (30): Accueil — `/`, Actions — `/actions`, Aide — `/help`, Armes — `/weapons`, Awards — `/awards`, Bans — `/bans`, Cas particuliers, Changement de langue — `/language/{locale}` (+22 more)

### Community 11 - "devDependencies"
Cohesion: 0.07
Nodes (28): alpinejs, chart.js, concurrently, @fontsource-variable/inter, laravel-vite-plugin, leaflet, dependencies, alpinejs (+20 more)

### Community 12 - "scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 14 - "Panneau Admin"
Cohesion: 0.09
Nodes (22): Actions — `/admin/actions`, Armes — `/admin/weapons`, Awards — `/admin/awards`, Bannissements — `/admin/bans`, Clans — `/admin/clans`, Config serveur — `/admin/server-configs`, Connexion, Dashboard — `/admin` (+14 more)

### Community 15 - "StatsService"
Cohesion: 0.07
Nodes (12): ChartController, GameController, LiveFeedController, GeoIPService, StatsService, Carbon\Carbon, Illuminate\Contracts\Pagination\LengthAwarePaginator, Illuminate\Http\JsonResponse (+4 more)

### Community 17 - "Closure"
Cohesion: 0.20
Nodes (7): EnsureNotInstalled, EnsureSteamUserAuthenticated, EnsureSuperAdmin, SetLocale, SyncSteamAdmin, Closure, Symfony\Component\HttpFoundation\Response

### Community 18 - "HLStatsX Community Edition — Laravel 13 Rebase"
Cohesion: 0.11
Nodes (18): About Laravel, Admin Panel, Agentic Development, Artisan Commands, Code of Conduct, Contributing, Database Note, HLStatsX Community Edition — Laravel 13 Rebase (+10 more)

### Community 19 - "AccountController"
Cohesion: 0.22
Nodes (3): VerifyEmailController, AccountController, Illuminate\Foundation\Auth\EmailVerificationRequest

### Community 20 - "AdminUpdateController"
Cohesion: 0.11
Nodes (7): CheckUpdateCommand, ComputeAwardsCommand, PruneEventsCommand, UpdatePlayerGeoIpCommand, AdminUpdateController, Illuminate\Console\Command, Symfony\Component\HttpFoundation\StreamedResponse

### Community 21 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.11
Nodes (9): ClanMember, Country, EventAction, EventConnect, EventKill, PlayerMap, PlayerWeapon, Illuminate\Database\Eloquent\Model (+1 more)

### Community 25 - "Services"
Cohesion: 0.15
Nodes (12): `AdminService`, Architecture, Authentification, `GeoIPService`, Internationalisation, Modèles Eloquent, `ServerStatusService`, Services (+4 more)

### Community 26 - "Clan"
Cohesion: 0.26
Nodes (3): AdminClanController, ClanController, Clan

### Community 27 - "admin.php"
Cohesion: 0.14
Nodes (3): AdminBanController, Ban, AdminService

### Community 31 - "Player"
Cohesion: 0.09
Nodes (3): Player, Illuminate\Database\Eloquent\Builder, Illuminate\Database\Eloquent\Relations\HasMany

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
Cohesion: 0.23
Nodes (3): DebugCustomQueryCommand, AdminGameController, Game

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
- **42 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Controller` connect `Controller` to `Server`, `AdminActionController`, `User`, `Illuminate\Http\RedirectResponse`, `Page`, `Illuminate\Http\Request`, `SteamAuthController.php`, `AdminHostGroupController`, `Option`, `StatsService`, `Award`, `HomeController`, `AccountController`, `AdminUpdateController`, `AdminThemeController`, `InstallController`, `cache.php`, `Clan`, `admin.php`, `VoiceCommController`, `SteamService`, `PlayerSignatureController`, `AdminClanTagController`, `PlayerController`, `AdminVoiceCommController`, `Game`, `AdminAdminUserController`, `AdminAuthController`, `AdminDashboardController`, `MapController.php`, `ChatController.php`, `AdminRankController`, `AdminRibbonController`, `AdminRoleController`, `AdminTeamController`, `ProfileController.php`, `AdminPlayerController`?**
  _High betweenness centrality (0.119) - this node is a cross-community bridge._
- **Why does `Player` connect `Player` to `User`, `Controller`, `Page`, `SteamAuthController.php`, `AdminDashboardController`, `StatsService`, `AccountController`, `AdminUpdateController`, `Illuminate\Database\Eloquent\Model`, `cache.php`, `Clan`, `admin.php`, `SteamService`, `AdminPlayerController`?**
  _High betweenness centrality (0.043) - this node is a cross-community bridge._
- **Why does `Game` connect `Game` to `Server`, `AdminActionController`, `Controller`, `Illuminate\Http\Request`, `AdminDashboardController`, `StatsService`, `Award`, `AdminRankController`, `AdminRibbonController`, `AdminRoleController`, `HomeController`, `AdminTeamController`, `Illuminate\Database\Eloquent\Model`, `cache.php`, `admin.php`, `Player`?**
  _High betweenness centrality (0.036) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _252 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Server` be split into smaller, more focused modules?**
  _Cohesion score 0.08139534883720931 - nodes in this community are weakly interconnected._
- **Should `install.sql` be split into smaller, more focused modules?**
  _Cohesion score 0.03508771929824561 - nodes in this community are weakly interconnected._
- **Should `composer.json` be split into smaller, more focused modules?**
  _Cohesion score 0.04081632653061224 - nodes in this community are weakly interconnected._