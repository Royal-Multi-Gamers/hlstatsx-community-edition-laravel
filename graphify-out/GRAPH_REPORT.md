# Graph Report - .  (2026-12-13)

## Corpus Check
- Large corpus: 16347 files · ~4,635,187 words. Semantic extraction will be expensive (many Claude tokens). Consider running on a subfolder.

## Summary
- 1337 nodes · 2116 edges · 273 communities (232 shown, 41 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 87 edges (avg confidence: 0.79)
- Token cost: 70,476 input · 0 output

## Community Hubs (Navigation)
- Admin CRUD Controllers
- Legacy SQL Schema
- Server Status Checks
- Composer Dependencies
- Admin Pages & Content
- Charts & Game Stats
- Player Signature Images
- Base Controller Hierarchy
- Self-Update System
- Game & Map Models
- Frontend Routes Docs
- NPM Frontend Stack
- Composer Scripts
- Breeze Auth Controllers
- Admin Routes Docs
- Awards & Ranks Pages
- Ban Management
- User Account Model
- README & Project Docs
- Install Guard Middleware
- Clan & Event Models
- Password Confirmation
- Steam OpenID Login
- Theme Service
- Architecture Docs
- Admin Awards
- Admin Clans
- Account Deletion Mail
- Steam Sync & Players
- Admin Options
- Session Login Flow
- Account Self-Service
- Voice Comm Integration
- Country & Connect Events
- Admin Clan Tags
- Admin Host Groups
- Admin Server Config
- Wiki Index
- Artisan Commands Docs
- Theme Import/Export Docs
- Admin User Management
- Admin Themes
- Admin Voice Servers
- Admin Weapons
- Profile Management
- Env Configuration Docs
- Installation Docs
- Legacy Admin Auth
- Admin Dashboard Charts
- Admin Maintenance Tools
- Player Detail Pages
- Admin Player Tools
- Chat Log
- Ingame Overlay Docs
- Home Page
- Steam ID Linking
- Pest Test Setup
- Legacy Admin Provider
- Legacy URL Redirects
- API Docs
- User Registration
- Player Weapon Stats
- Profile Views
- LocaleController.php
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

## Communities (273 total, 41 thin omitted)

### Community 0 - "Admin CRUD Controllers"
Cohesion: 0.05
Nodes (12): AdminActionController, AdminGameController, AdminRankController, AdminRibbonController, AdminRoleController, AdminTeamController, Action, Game (+4 more)

### Community 1 - "Legacy SQL Schema"
Cohesion: 0.04
Nodes (56): `geoLiteCity_Blocks`, `geoLiteCity_Location`, `hlstats_Actions`, `hlstats_Awards`, `hlstats_Clans`, `hlstats_ClanTags`, `hlstats_Countries`, `hlstats_Events_Admin` (+48 more)

### Community 2 - "Server Status Checks"
Cohesion: 0.07
Nodes (11): CheckServersCommand, CheckUpdateCommand, ComputeAwardsCommand, DebugCustomQueryCommand, PruneEventsCommand, UpdatePlayerGeoIpCommand, AdminServerController, ServerController (+3 more)

### Community 3 - "Composer Dependencies"
Cohesion: 0.04
Nodes (48): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+40 more)

### Community 4 - "Admin Pages & Content"
Cohesion: 0.06
Nodes (12): AdminPageController, PhpMailTransport, Page, AppServiceProvider, UserFactory, up(), Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\ServiceProvider (+4 more)

### Community 5 - "Charts & Game Stats"
Cohesion: 0.07
Nodes (12): ChartController, GameController, LiveFeedController, GeoIPService, StatsService, Carbon\Carbon, Illuminate\Contracts\Pagination\LengthAwarePaginator, Illuminate\Http\JsonResponse (+4 more)

### Community 6 - "Player Signature Images"
Cohesion: 0.13
Nodes (6): PlayerSignatureController, SitemapController, GameMap, PlayerSignatureService, GdImage, Illuminate\Http\Response

### Community 7 - "Base Controller Hierarchy"
Cohesion: 0.09
Nodes (8): Controller, ActionController, BanController, MapController, PageController, RoleController, SearchController, WeaponController

### Community 8 - "Self-Update System"
Cohesion: 0.11
Nodes (3): AdminUpdateController, InstallController, Symfony\Component\HttpFoundation\StreamedResponse

### Community 9 - "Game & Map Models"
Cohesion: 0.09
Nodes (3): Player, Illuminate\Database\Eloquent\Builder, Illuminate\Database\Eloquent\Relations\HasMany

### Community 10 - "Frontend Routes Docs"
Cohesion: 0.07
Nodes (30): Accueil — `/`, Actions — `/actions`, Aide — `/help`, Armes — `/weapons`, Awards — `/awards`, Bans — `/bans`, Cas particuliers, Changement de langue — `/language/{locale}` (+22 more)

### Community 11 - "NPM Frontend Stack"
Cohesion: 0.07
Nodes (28): alpinejs, chart.js, concurrently, @fontsource-variable/inter, laravel-vite-plugin, leaflet, dependencies, alpinejs (+20 more)

### Community 12 - "Composer Scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 13 - "Breeze Auth Controllers"
Cohesion: 0.15
Nodes (7): EmailVerificationNotificationController, EmailVerificationPromptController, NewPasswordController, PasswordController, VerifyEmailController, Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Http\RedirectResponse

### Community 14 - "Admin Routes Docs"
Cohesion: 0.09
Nodes (22): Actions — `/admin/actions`, Armes — `/admin/weapons`, Awards — `/admin/awards`, Bannissements — `/admin/bans`, Clans — `/admin/clans`, Config serveur — `/admin/server-configs`, Connexion, Dashboard — `/admin` (+14 more)

### Community 15 - "Awards & Ranks Pages"
Cohesion: 0.20
Nodes (4): AwardController, CountryController, IngameController, Illuminate\Http\Request

### Community 16 - "Ban Management"
Cohesion: 0.14
Nodes (3): AdminBanController, Ban, AdminService

### Community 17 - "User Account Model"
Cohesion: 0.14
Nodes (7): User, DatabaseSeeder, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Seeder, Illuminate\Notifications\Notifiable

### Community 18 - "README & Project Docs"
Cohesion: 0.11
Nodes (18): About Laravel, Admin Panel, Agentic Development, Artisan Commands, Code of Conduct, Contributing, Database Note, HLStatsX Community Edition — Laravel 13 Rebase (+10 more)

### Community 19 - "Install Guard Middleware"
Cohesion: 0.20
Nodes (7): EnsureNotInstalled, EnsureSteamUserAuthenticated, EnsureSuperAdmin, SetLocale, SyncSteamAdmin, Closure, Symfony\Component\HttpFoundation\Response

### Community 20 - "Clan & Event Models"
Cohesion: 0.16
Nodes (4): ClanMember, EventAction, EventKill, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 21 - "Password Confirmation"
Cohesion: 0.18
Nodes (6): ConfirmablePasswordController, PasswordResetLinkController, AppLayout, GuestLayout, Illuminate\View\Component, Illuminate\View\View

### Community 22 - "Steam OpenID Login"
Cohesion: 0.23
Nodes (3): SteamAuthController, Admin, Illuminate\Foundation\Auth\User

### Community 24 - "Architecture Docs"
Cohesion: 0.15
Nodes (12): `AdminService`, Architecture, Authentification, `GeoIPService`, Internationalisation, Modèles Eloquent, `ServerStatusService`, Services (+4 more)

### Community 26 - "Admin Clans"
Cohesion: 0.26
Nodes (3): AdminClanController, ClanController, Clan

### Community 27 - "Account Deletion Mail"
Cohesion: 0.20
Nodes (6): ConfirmAccountDeletion, Illuminate\Notifications\Messages\MailMessage, Illuminate\Notifications\Notification, Illuminate\Support\Facades\Notification, TestResponse, fakeSteamCallback()

### Community 33 - "Country & Connect Events"
Cohesion: 0.24
Nodes (4): Country, EventConnect, PlayerMap, Illuminate\Database\Eloquent\Model

### Community 37 - "Wiki Index"
Cohesion: 0.24
Nodes (4): HLStatsX Community Edition — Laravel 13 Rebase, Pages du wiki, Principe fondamental, Stack technique

### Community 38 - "Artisan Commands Docs"
Cohesion: 0.20
Nodes (9): Commandes Artisan & Planificateur, Commandes HLStatsX, Commandes Laravel utiles, `hlstats:check-servers`, `hlstats:compute-awards`, `hlstats:prune-events`, `hlstats:steam-sync`, `location:update` (+1 more)

### Community 39 - "Theme Import/Export Docs"
Cohesion: 0.20
Nodes (10): Application du thème, Créer un thème custom, Export, Import, Import / Export ZIP, Référence des variables CSS, Structure d'un `theme.json`, Système de Thèmes (+2 more)

### Community 44 - "Profile Management"
Cohesion: 0.28
Nodes (3): ProfileController, ProfileUpdateRequest, Illuminate\Foundation\Http\FormRequest

### Community 45 - "Env Configuration Docs"
Cohesion: 0.22
Nodes (9): Application, Base de données, Configuration, GeoIP (MaxMind), Mail (optionnel), Optimisation en production, Options du site, Redis (cache & sessions) (+1 more)

### Community 46 - "Installation Docs"
Cohesion: 0.25
Nodes (8): Extensions PHP, Installation, Migration de mot de passe admin, Mises à jour, Planificateur cron, Prérequis, Serveur de développement, Vérification post-installation

### Community 53 - "Ingame Overlay Docs"
Cohesion: 0.29
Nodes (6): Exemple de configuration serveur (CSGO/CSS), Layout, Overlay In-game, Page `statsme` — `/ingame/statsme`, Paramètres communs, Routes disponibles

### Community 57 - "Legacy Admin Provider"
Cohesion: 0.60
Nodes (3): HlstatsAdminProvider, Illuminate\Auth\EloquentUserProvider, Illuminate\Contracts\Auth\Authenticatable

### Community 60 - "API Docs"
Cohesion: 0.40
Nodes (5): API, Graphique d'activité — `GET /api/v1/chart/activity/{serverId}`, Live Feed — `GET /api/v1/live-feed`, Marqueurs de carte — `GET /api/v1/map/markers`, Statut d'un serveur — `GET /servers/{id}/status`

### Community 63 - "Profile Views"
Cohesion: 0.50
Nodes (3): profile.partials.delete-user-form, profile.partials.update-password-form, profile.partials.update-profile-information-form

### Community 83 - "Generate Version Migration workflow"
Cohesion: 0.67
Nodes (3): Generate Version Migration workflow, Release zip archive (git archive + public/build), webapp_version migration (hlstats_Options)

## Knowledge Gaps
- **253 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+248 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **41 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Controller` connect `Base Controller Hierarchy` to `Admin CRUD Controllers`, `Server Status Checks`, `Admin Pages & Content`, `Charts & Game Stats`, `Player Signature Images`, `Self-Update System`, `Breeze Auth Controllers`, `Awards & Ranks Pages`, `Ban Management`, `Password Confirmation`, `Steam OpenID Login`, `Admin Awards`, `Admin Clans`, `Steam Sync & Players`, `Admin Options`, `Session Login Flow`, `Account Self-Service`, `Voice Comm Integration`, `Admin Clan Tags`, `Admin Host Groups`, `Admin Server Config`, `Admin User Management`, `Admin Themes`, `Admin Voice Servers`, `Admin Weapons`, `Profile Management`, `Legacy Admin Auth`, `Admin Dashboard Charts`, `Admin Maintenance Tools`, `Player Detail Pages`, `Admin Player Tools`, `Chat Log`, `Home Page`, `Steam ID Linking`, `Legacy URL Redirects`, `User Registration`, `LocaleController.php`?**
  _High betweenness centrality (0.112) - this node is a cross-community bridge._
- **Why does `Player` connect `Game & Map Models` to `Country & Connect Events`, `Server Status Checks`, `Charts & Game Stats`, `Player Signature Images`, `Base Controller Hierarchy`, `Breeze Auth Controllers`, `Ban Management`, `Admin Dashboard Charts`, `Admin Player Tools`, `Clan & Event Models`, `Steam OpenID Login`, `Steam ID Linking`, `Admin Clans`, `Service Tests`, `Steam Sync & Players`, `Account Self-Service`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **Why does `Game` connect `Admin CRUD Controllers` to `Country & Connect Events`, `Server Status Checks`, `Charts & Game Stats`, `Base Controller Hierarchy`, `Game & Map Models`, `Ban Management`, `Admin Dashboard Charts`, `Admin Maintenance Tools`, `Clan & Event Models`, `Home Page`, `Admin Awards`, `Service Tests`?**
  _High betweenness centrality (0.035) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _253 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Admin CRUD Controllers` be split into smaller, more focused modules?**
  _Cohesion score 0.052214452214452214 - nodes in this community are weakly interconnected._
- **Should `Legacy SQL Schema` be split into smaller, more focused modules?**
  _Cohesion score 0.03508771929824561 - nodes in this community are weakly interconnected._
- **Should `Server Status Checks` be split into smaller, more focused modules?**
  _Cohesion score 0.06676342525399129 - nodes in this community are weakly interconnected._