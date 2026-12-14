# Themes

This guide is for admins and contributors who create or customise themes for HLStatsX CE Laravel.

A theme is a single `theme.json` file. It sets CSS custom properties (colours, fonts, spacing, radii...) plus a few extra options (logo, header menu, chart and map styling). No PHP, CSS or build step is needed to make a theme.

## 1. How it works

1. Every supported CSS variable has a default in `resources/css/app.css`, in the `@layer base { :root { ... } }` block. Many defaults are *derived* from other tokens with `var()` or `color-mix()`.
2. `ThemeService::getCssVariables()` turns the `colors`, `typography`, `layout` and `components` sections of the theme into an unlayered `:root { --key: value; }` block in `<head>`. It wins over the defaults.
3. Any key you leave out falls back to the default. Because defaults are derived, changing one base token (for example `accent-primary`) re-colours everything that is derived from it.

### Which theme a visitor sees

Every visitor sees the theme activated in Admin > Themes. There is no per-visitor theme choice.

## 2. File layout

```
resources/themes/<slug>/theme.json      built-in themes (shipped with the app)
storage/app/themes/<slug>/theme.json    custom themes (created or imported in the admin)
public/images/themes/<slug>/logo.svg    optional logo (any path under public/ works)
```

Built-in themes: `arctic-light`, `carbon`, `hlstatsx-classic`, `hlstatsx-dark`, `midnight-blue`, `neon-green`, `rmg-neon`.

A custom theme with the same slug as a built-in one overrides it. The admin Themes page can also duplicate, export (ZIP) and import (ZIP) themes. A ZIP must contain `<folder>/theme.json`.

## 3. theme.json reference

Top level:

```json
{
  "meta":       { ... },
  "colors":     { ... },
  "typography": { ... },
  "layout":     { ... },
  "components": { ... },
  "logo":       { ... },
  "header":     { ... },
  "charts":     { ... }
}
```

Only `meta.slug`, `meta.name` and a `colors` object are required (`ThemeService::validate()`). Everything else is optional.

In the tables below, "derived" means the default references other tokens; the formula is shown. Keys are written without the `--` prefix (`bg-body` becomes `--bg-body`). Defaults come from `resources/css/app.css`.

### 3.1 `meta`

| Key | Purpose |
|---|---|
| `slug` | Unique id: folder name, URL (`/theme/{slug}`), cookie value. Use `a-z`, `0-9`, `-`. |
| `name` | Display name in the picker and admin. |
| `description` | Short text shown on the admin theme card. |
| `author` | Author name. |
| `version` | Theme version (free text, e.g. `1.0.0`). |
| `schema` | Set to `2` for the current format. |

### 3.2 `colors` - base palette

| Key | Purpose | Default |
|---|---|---|
| `bg-body` | Page background | `#0d1117` |
| `bg-surface` | Cards and panels | `#161b22` |
| `bg-surface-alt` | Alternate surface (table headers, chips) | derived: `color-mix(in srgb, bg-surface 88%, text-heading)` |
| `bg-header` | Top header | derived: `bg-surface` |
| `bg-sidebar` | Sidebar / drawer | derived: `bg-header` |
| `bg-surface-hover` | Hovered surface | derived: `color-mix(in srgb, bg-surface 90%, text-heading)` |
| `bg-input` | Form fields | derived: `bg-body` |
| `bg-modal` | Modals | derived: `bg-surface` |
| `bg-tooltip` / `text-tooltip` | Tooltip background / text | `#0f172a` / `#f8fafc` |
| `bg-row-even` / `bg-row-odd` | Table row stripes | derived: `bg-surface` / `bg-surface-alt` |
| `bg-nav-tab` | Inactive nav tab | derived: `bg-surface-alt` |
| `bg-nav-tab-active` | Active nav tab | derived: `accent-primary` |
| `border` | Borders and dividers | `#30363d` |
| `border-hover` | Hovered border | derived: `color-mix(in srgb, border 55%, text-secondary)` |
| `text-primary` | Body text | `#c9d1d9` |
| `text-secondary` | Secondary text | `#8b949e` |
| `text-muted` | Hints, placeholders | derived: `color-mix(in srgb, text-secondary 70%, bg-body)` |
| `text-heading` | Headings | `#f0f6fc` |
| `text-inverse` | Text on dark/light inverted areas | `#ffffff` |
| `text-on-accent` | Text on accent backgrounds | derived: `btn-gold-text` (legacy) or `#ffffff` |
| `link` / `link-hover` | Links | `#58a6ff` / `#79c0ff` |
| `accent-primary` | Main brand colour | `#238636` |
| `accent-secondary` | Second brand colour | `#3fb950` |
| `accent-tertiary` | Third accent | derived: `link` |
| `accent-gradient` | Gradient for highlights | derived: `linear-gradient(135deg, accent-primary, accent-secondary)` |
| `accent-soft` | Soft accent tint (selected rows, chips) | derived: `color-mix(in srgb, accent-primary 14%, transparent)` |
| `rank-gold` / `rank-silver` / `rank-bronze` | Top-3 rank colours | `#f5c518` / `#c0c7d1` / `#d08a4c` |
| `focus-ring` | Keyboard focus outline | derived: `color-mix(in srgb, accent-secondary 65%, transparent)` |
| `color-scheme` | `dark` or `light`: native controls and scrollbars | `dark` |

### 3.3 `colors` - status and data

| Key | Purpose | Default |
|---|---|---|
| `status-online` | Online / positive | `#3fb950` |
| `status-offline` | Offline / negative | `#f85149` |
| `status-warning` | Warning | `#d29922` |
| `status-info` | Info | derived: `link` |
| `status-success` | Success | derived: `status-online` |
| `status-error` | Error | derived: `status-offline` |
| `activity-high` / `activity-mid` / `activity-low` | Activity bars | derived: `status-online` / `status-warning` / `status-offline` |
| `chart-line` | Chart series 1 | derived: `accent-secondary` |
| `chart-line-2` | Chart series 2 | derived: `link` |
| `chart-line-3` | Chart series 3 | derived: `status-warning` |
| `chart-grid` | Chart grid lines | derived: `color-mix(in srgb, border 70%, transparent)` |
| `chart-bg` | Chart background | `transparent` |
| `chart-text` | Chart labels | derived: `text-secondary` |
| `map-marker` | World-map server marker | derived: `accent-primary` |
| `map-marker-player` | World-map player marker | derived: `accent-secondary` |

Charts with more than three series continue with `accent-primary`, `status-warning`, `status-error`, `accent-tertiary`.

### 3.4 `colors` - components

| Key | Purpose | Default |
|---|---|---|
| `btn-primary-bg` | Primary button background | derived: `btn-gold-bg` (legacy) or `accent-primary` |
| `btn-primary-text` | Primary button text | derived: `btn-gold-text` (legacy) or `text-on-accent` |
| `btn-success-bg` | Success button background | derived: `btn-green-bg` (legacy) or `status-success` |
| `btn-success-text` | Success button text | derived: `btn-green-text` (legacy) or `#ffffff` |
| `btn-secondary-bg` / `btn-secondary-text` | Secondary button | derived: `bg-surface-alt` / `text-primary` |
| `btn-danger-bg` / `btn-danger-text` | Danger button | derived: `status-error` / `#ffffff` |
| `badge-bg` / `badge-text` | Badges | derived: `bg-surface-alt` / `text-secondary` |
| `notification-bg` | Toasts | derived: `bg-modal` |
| `table-header-bg` / `table-header-text` | Table header | derived: `bg-surface-alt` / `text-secondary` |
| `table-row-hover` | Hovered table row | derived: `bg-surface-hover` |

### 3.5 `typography`

| Key | Purpose | Default |
|---|---|---|
| `font-family-base` | Body font stack | `'Inter Variable', 'Inter', 'Segoe UI', system-ui, sans-serif` |
| `font-family-heading` | Headings | derived: `font-family-base` |
| `font-family-mono` | Code, numbers | `ui-monospace, 'Cascadia Code', Consolas, 'Courier New', monospace` |
| `font-size-base` | Base size | `14px` |
| `font-size-sm` | Small | `12px` |
| `font-size-xs` | Extra small | derived: `calc(font-size-sm - 1px)` |
| `font-size-lg` / `-xl` / `-2xl` / `-3xl` | Larger sizes | `16px` / `20px` / `24px` / `30px` |
| `font-weight-normal` / `-medium` / `-bold` | Weights | `400` / `500` / `700` |
| `line-height` | Body line height | `1.5` |
| `letter-spacing` | Body letter spacing | `normal` |

Web fonts are not loaded by the theme. Use a font that is installed, bundled by the app, or a system stack.

### 3.6 `layout`

| Key | Purpose | Default |
|---|---|---|
| `header-height` | Header height | `60px` |
| `sidebar-width` / `sidebar-collapsed-width` | Sidebar widths | `240px` / `72px` |
| `container-max-width` | Page max width | `1400px` (raised to `1760px` on very wide screens) |
| `content-width` | Reserved; no longer read by the current templates (pages use the full container width) | `72ch` |
| `border-radius-sm` / `-md` / `-lg` / `-xl` | Corner radii | `4px` / `8px` / `12px` / `16px` |
| `border-radius-pill` | Fully rounded | `999px` |
| `spacing` | Base spacing | `16px` (`12px` on small screens) |
| `card-padding` / `card-gap` | Card padding and grid gap | `16px` / `16px` (`12px` on small screens) |
| `row-height` | Table row height | `36px` |
| `table-padding-x` / `table-padding-y` | Table cell padding | `12px` / `8px` |

### 3.7 `components`

| Key | Purpose | Default |
|---|---|---|
| `card-shadow` | Card shadow | `0 1px 2px rgb(0 0 0 / 0.18)` |
| `card-border` | Card border (full shorthand) | derived: `1px solid border` |
| `button-radius` | Button radius | derived: `border-radius-md` |
| `button-height` | Button height | `36px` |
| `input-radius` | Field radius | derived: `border-radius-md` |
| `input-height` | Field height | `36px` |
| `modal-radius` | Modal radius | derived: `border-radius-lg` |
| `dropdown-shadow` | Menus and popovers | `0 12px 32px rgb(0 0 0 / 0.35)` |
| `tooltip-radius` | Tooltip radius | derived: `border-radius-sm` |
| `badge-radius` | Badge radius | derived: `border-radius-pill` |
| `transition-duration` | Animation speed | `160ms` |
| `transition-easing` | Easing curve | `cubic-bezier(0.2, 0.7, 0.2, 1)` |
| `map-tile-filter` | CSS `filter` applied to the map tiles only (markers keep their colours); dark themes use it to darken OpenStreetMap tiles, e.g. `invert(1) hue-rotate(180deg) brightness(0.85)` | `none` |

### 3.8 `logo`

Rendered by `components/layout/brand.blade.php` (header, and the picker preview via `/theme/{slug}`).

| Key | Purpose | Default |
|---|---|---|
| `text` | Site name next to or instead of the logo | site name from config (`HLStatsX: CE`) |
| `image` | Logo file: path relative to `public/`, or an absolute URL | none |
| `show-text` | With an `image`: also show `text` beside it | `false` |
| `show-icon` | Without an `image`: show the round initial-letter icon | `true` |

### 3.9 `header`

| Key | Purpose | Default |
|---|---|---|
| `nav-buttons` | Extra links in the header "More" menu: `[{ "label": "Wiki", "url": "https://..." }]` | `[]` |
| `show-social-icons` | Reserved; present in the shipped themes, not read by the current templates | - |

Rules for `nav-buttons`: entries with an empty or `#` URL are skipped; labels `Contents`, `Search`, `Forums` and `Help` are skipped because those entries are built in. `http(s)://` URLs open in a new tab. Labels go through the translator.

### 3.10 `charts`

| Key | Purpose | Default |
|---|---|---|
| `map-tiles` | Leaflet tile URL template for world maps (home, game, player pages) | `https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png` |
| `style` | `dark` or `light` hint; present in the shipped themes, not read by the current code | - |

Pick a dark tile set (for example CARTO `dark_all`) for dark themes. Chart colours come from the `chart-*` tokens in `colors`, not from this section.

## 4. Backward compatibility

- Old `theme.json` files keep working. Missing keys fall back to the defaults above, so nothing needs to be migrated by hand.
- Legacy keys `btn-gold-bg`, `btn-gold-text`, `btn-green-bg`, `btn-green-text` are still honoured. They act as aliases of `btn-primary-*` and `btn-success-*`; setting the new key wins.
- To "migrate" a theme: add the keys you want to override and set `meta.schema` to `2`. That is all.

## 5. Create a new theme

1. Copy a built-in folder (or use Duplicate on the admin Themes page):
   `resources/themes/hlstatsx-dark` to `storage/app/themes/my-theme` (custom themes live in `storage/app/themes`; do not edit built-ins unless you contribute to the repo).
2. In `theme.json`, change `meta.slug` (must match the folder name), `meta.name`, `author`, `description`.
3. Delete keys you do not want to customise. Keep the base palette; derived tokens follow it.
4. Optionally put a logo in `public/images/themes/my-theme/` and set `logo.image`.
5. Test it (section 7).

Minimal example, base palette only:

```json
{
  "meta": {
    "slug": "my-theme",
    "name": "My Theme",
    "description": "Purple on dark",
    "author": "me",
    "version": "1.0.0",
    "schema": 2
  },
  "colors": {
    "bg-body": "#0b0a14",
    "bg-surface": "#16142a",
    "border": "#2c2950",
    "text-primary": "#d7d4f0",
    "text-secondary": "#9a96c4",
    "text-heading": "#ffffff",
    "link": "#a78bfa",
    "accent-primary": "#7c3aed",
    "accent-secondary": "#a78bfa",
    "color-scheme": "dark"
  }
}
```

Cards, tables, buttons, charts, maps and badges all follow these ten values through derivation. For a light theme set `color-scheme` to `light` and use a light `bg-body`/`bg-surface`; also check `text-heading`, which is used as the mixing colour for hover surfaces.

## 6. Value constraints (security)

Values are validated before they are written into the page; an invalid entry is silently ignored (the default applies).

| Part | Rule |
|---|---|
| Key | Letters, digits and `-` only (`/^[A-Za-z0-9\-]+$/`). |
| Value | Must be a scalar (string or number), non-empty, and must not contain `<` `>` `{` `}` `;` `@` `\` or a backtick. |

This blocks injection of extra rules, `@import`, tags or escapes. Consequences: no `@font-face` or `@import` in a theme, no `;` inside a value. `url(...)`, `var()`, `color-mix()`, `calc()` and gradients are fine. Also sections other than the four CSS sections (`logo`, `header`, `charts`, `meta`) are never turned into CSS.

## 7. Test a theme

- Admin > Themes, activate the theme.
- Custom themes only exist per environment; the active theme is cached (`theme.active`, 1 hour), so re-activating it from the admin refreshes the default. Edits to a file are picked up on the next load of that theme; if the default theme does not change, run `php artisan cache:clear`.
- Check: a card page, a table on a narrow screen, a chart (home page), a world map, a modal, a toast, a focus ring (Tab key).
- Watch contrast: `text-on-accent` / `btn-primary-text` on `accent-primary`, `text-muted` on `bg-surface`.

## 8. Design system classes

Themes change tokens, not markup. These are the main classes in `resources/css/app.css` that consume them; reuse them in new views instead of inventing styles.

| Area | Classes |
|---|---|
| Layout | `hlx-app-shell`, `hlx-container`, `hlx-main-content`, `hlx-grid` (`--2`, `--3`, `--cards`, `--stats`, `--main-aside`), `hlx-span-2`, `hlx-span-full`, `hlx-stack` |
| Header / nav | `hlx-header`, `hlx-topbar`, `hlx-brand` (`__logo`, `__icon`, `__text`), `hlx-nav`, `hlx-nav__link`, `hlx-subnav`, `hlx-breadcrumb`, `hlx-drawer`, `hlx-footer` |
| Cards | `hlx-card` (`__header`, `__title`, `__body`, `__footer`), `hlx-surface`, `hlx-surface-alt`, `hlx-page-head`, `hlx-page-title`, `hlx-section-title` |
| Buttons | `hlx-btn` + `--primary`, `--secondary`, `--success`, `--danger`, `--ghost`, `--sm`; `hlx-icon-btn` |
| Forms | `hlx-input`, `hlx-select`, `hlx-label`, `hlx-toolbar` (`__field`, `__field--grow`), `hlx-search` |
| Tables | `hlx-table-wrap`, `hlx-table`, `hlx-row-even`, `hlx-row-odd`, `hlx-table--stack` |
| Stats | `hlx-stat` (`__label`, `__value`, `__hint`, `__icon`), `hlx-progress`, `hlx-activity-bar`, `hlx-rank` (`--1`..`--3`) |
| Badges / status | `hlx-badge` (`--accent`, `--success`, `--warning`, `--error`), `hlx-status-dot`, `hlx-status-online`, `hlx-status-offline`, `hlx-avatar` |
| Feedback | `hlx-alert` (`--success`, `--warning`, `--error`), `hlx-toast`, `hlx-modal`, `hlx-empty`, `hlx-skeleton`, `hlx-spinner` |
| Menus / tabs | `hlx-dropdown` (`__menu`, `__item`, `__label`, `__sep`), `hlx-tabs`, `hlx-tab`, `hlx-pagination` |
| Lists / servers | `hlx-list` (`__item`, `__main`, `__title`, `__meta`), `hlx-server` (`__head`, `__name`, `__players`, `__meta`) |
| Misc | `hlx-muted`, `hlx-num`, `hlx-mono`, `hlx-truncate`, `hlx-sr-only`, `hlx-chart`, `hlx-theme-card` (admin theme preview) |

### Stacked tables on mobile

Add `hlx-table--stack` to a `hlx-table` and give each `<td>` a `data-label`. At 768 px and below each row becomes a block and the label is shown before the value; a cell without `data-label` shows no label.

```html
<table class="hlx-table hlx-table--stack">
  <thead><tr><th>Player</th><th>Skill</th></tr></thead>
  <tbody>
    <tr><td data-label="Player">Alice</td><td data-label="Skill">1520</td></tr>
  </tbody>
</table>
```

### Rules for contributors

- Never hard-code colours, radii or fonts in CSS or templates; use the tokens (`var(--accent-primary)`, `var(--border-radius-md)`).
- Need a new token? Add it with a sensible, derived default to the `:root` block in `app.css`, then document it here.
- Charts and maps read tokens at render time (`themeColor('--chart-line')`), so they follow theme changes without a reload.
