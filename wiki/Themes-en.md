# Theme System

[🇫🇷 Français](Themes) · 🇬🇧 English

A theme is a simple `theme.json` file that redefines CSS variables (colors, fonts, spacing, radii) as well as the logo, header menu, and the style of cards and charts. No PHP, CSS, or build process is required to create one.

> [!NOTE]
> There is **no** theme selector for visitors: everyone sees the theme activated by a super admin in [Admin → Themes](Admin-Panel-en#system). The old `/theme/{slug}` route and the `hlx_theme` cookie no longer exist.

## Built-in Themes

Located in `resources/themes/`.

| Slug | Description |
|------|-------------|
| `hlstatsx-dark` | Original dark theme, used by default |
| `hlstatsx-classic` | Style of the old PHP version, anthracite gray background |
| `midnight-blue` | Dark blue palette, purple and cyan accents |
| `carbon` | Pure black background, bright red accents, industrial style |
| `neon-green` | Black background, neon green terminal style |
| `rmg-neon` | Royal Multi Gamers dark gaming dashboard, blue and cyan accents |
| `arctic-light` | Light theme |

## Managing Themes

In **Admin → Themes** (super admin):

| Action | Effect |
|--------|-------|
| Activate | Sets the active theme (`theme_active` option) |
| Edit | Editor for colors, typography, layout, and components, with live preview |
| Copy | Duplicates a theme under a new slug (`<slug>-copy-xxxxxx`) |
| Delete | Possible for a custom inactive theme |

Custom themes are stored in `storage/app/themes/<slug>/theme.json`. A custom theme with the same slug as a built-in theme overrides it: saving a modification to a built-in theme therefore creates an override in `storage/app/themes/`.

> [!TIP]
> To start from a clean base, copy an existing theme and modify the copy rather than the built-in theme.

> [!NOTE]
> ZIP import and export exist in `ThemeService`, but no admin page currently exposes them.

## `theme.json` Schema (v2)

Only `meta.slug`, `meta.name`, and a `colors` object are required. Any omitted key falls back to its default value, defined in `resources/css/app.css` (`:root` block). Many defaults are derived from other variables (`var()`, `color-mix()`): changing `accent-primary` is enough to recolor everything that depends on it.

```json
{
  "meta": {
    "slug": "mon-theme",
    "name": "My Theme",
    "description": "Description courte",
    "author": "Auteur",
    "version": "1.0.0",
    "schema": 2
  },
  "colors": {
    "bg-body": "#0d1117",
    "bg-surface": "#161b22",
    "text-primary": "#c9d1d9",
    "accent-primary": "#238636",
    "accent-secondary": "#3fb950",
    "color-scheme": "dark"
  },
  "typography": { "font-size-base": "14px" },
  "layout": { "border-radius-md": "8px" },
  "components": { "map-tile-filter": "none" },
  "logo": { "text": "Mon site", "show-icon": true },
  "header": { "nav-buttons": [{ "label": "Wiki", "url": "https://example.com" }] },
  "charts": { "map-tiles": "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png" }
}
```

| Section | Content |
|---------|---------|
| `meta` | Theme identity (`slug` in `a-z`, `0-9`, `-`) |
| `colors` | Base palette, statuses and data (charts, activity, map markers), components (buttons, badges, tables) |
| `typography` | Fonts, sizes, weights, line height |
| `layout` | Header height, widths, radii, spacing, tables |
| `components` | Shadows, heights and radii of buttons and fields, transitions, map tile filter |
| `logo` | Text, image, icon display |
| `header` | Additional links in the "More" menu |
| `charts` | Leaflet tile template |

> [!TIP]
> The complete key-by-key reference, with default values and derivation formulas, is in [`docs/THEMES.md`](https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel/blob/main/docs/THEMES.md) in the repository.

## Theme Application

`ThemeService` converts the `colors`, `typography`, `layout`, and `components` sections into a `:root { --key: value; }` block injected into the `<head>` of each page. It overrides the defaults in `app.css`. Keys and values are filtered (characters `< > { } ; @ \` and backtick are rejected) to prevent any CSS injection.

The active theme is cached for 1 hour under the key `theme.active`, in the configured cache (`CACHE_STORE`, `database` by default).

> [!WARNING]
> Activating a theme clears this cache, but saving a modification does not. If the site does not reflect your changes to the active theme, clear the key:
>
> ```bash
> php artisan cache:forget theme.active
> ```

---

← [Home](Home-en)
