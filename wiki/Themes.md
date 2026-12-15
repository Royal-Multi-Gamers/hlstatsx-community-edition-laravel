# Système de Thèmes

🇫🇷 Français · [🇬🇧 English](Themes-en)

Un thème est un simple fichier `theme.json` qui redéfinit des variables CSS (couleurs, polices, espacements, rayons) ainsi que le logo, le menu d'en-tête et le style des cartes et graphiques. Aucun PHP, CSS ni build n'est nécessaire pour en créer un.

> [!NOTE]
> Il n'y a **pas** de sélecteur de thème pour les visiteurs : tout le monde voit le thème activé par un super admin dans [Admin → Thèmes](Admin-Panel#système). L'ancienne route `/theme/{slug}` et le cookie `hlx_theme` n'existent plus.

## Thèmes intégrés

Situés dans `resources/themes/`.

| Slug | Description |
|------|-------------|
| `hlstatsx-dark` | Thème sombre original, utilisé par défaut |
| `hlstatsx-classic` | Style de l'ancienne version PHP, fond gris anthracite |
| `midnight-blue` | Palette sombre bleutée, accents violet et cyan |
| `carbon` | Fond noir pur, accents rouge vif, style industriel |
| `neon-green` | Fond noir, vert néon style terminal |
| `rmg-neon` | Dashboard gaming sombre Royal Multi Gamers, accents bleu et cyan |
| `arctic-light` | Thème clair |

## Gérer les thèmes

Dans **Admin → Thèmes** (super admin) :

| Action | Effet |
|--------|-------|
| Activer | Définit le thème actif (option `theme_active`) |
| Modifier | Éditeur de couleurs, typographie, mise en page et composants, avec aperçu en direct |
| Copier | Duplique un thème sous un nouveau slug (`<slug>-copy-xxxxxx`) |
| Supprimer | Possible pour un thème personnalisé non actif |

Les thèmes personnalisés sont stockés dans `storage/app/themes/<slug>/theme.json`. Un thème personnalisé de même slug qu'un thème intégré le remplace : enregistrer une modification d'un thème intégré crée donc une surcharge dans `storage/app/themes/`.

> [!TIP]
> Pour partir d'une base propre, copiez un thème existant puis modifiez la copie plutôt que le thème intégré.

> [!NOTE]
> L'import et l'export ZIP existent dans `ThemeService`, mais aucune page d'administration ne les expose actuellement.

## Schéma d'un `theme.json` (v2)

Seuls `meta.slug`, `meta.name` et un objet `colors` sont obligatoires. Toute clé omise retombe sur sa valeur par défaut, définie dans `resources/css/app.css` (bloc `:root`). Beaucoup de défauts sont dérivés d'autres variables (`var()`, `color-mix()`) : changer `accent-primary` suffit à recolorer tout ce qui en dépend.

```json
{
  "meta": {
    "slug": "mon-theme",
    "name": "Mon Thème",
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

| Section | Contenu |
|---------|---------|
| `meta` | Identité du thème (`slug` en `a-z`, `0-9`, `-`) |
| `colors` | Palette de base, statuts et données (graphiques, activité, marqueurs de carte), composants (boutons, badges, tableaux) |
| `typography` | Polices, tailles, graisses, interligne |
| `layout` | Hauteur d'en-tête, largeurs, rayons, espacements, tableaux |
| `components` | Ombres, hauteurs et rayons des boutons et champs, transitions, filtre des tuiles de carte |
| `logo` | Texte, image, affichage de l'icône |
| `header` | Liens supplémentaires du menu « More » |
| `charts` | Gabarit des tuiles Leaflet |

> [!TIP]
> La référence complète clé par clé, avec les valeurs par défaut et les formules de dérivation, est dans [`docs/THEMES.md`](https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel/blob/main/docs/THEMES.md) du dépôt.

## Application du thème

`ThemeService` convertit les sections `colors`, `typography`, `layout` et `components` en un bloc `:root { --clé: valeur; }` injecté dans le `<head>` de chaque page. Il l'emporte sur les défauts de `app.css`. Les clés et valeurs sont filtrées (caractères `< > { } ; @ \` et backtick refusés) pour empêcher toute injection CSS.

Le thème actif est mis en cache 1 heure sous la clé `theme.active`, dans le cache configuré (`CACHE_STORE`, `database` par défaut).

> [!WARNING]
> L'activation d'un thème vide ce cache, mais pas l'enregistrement d'une modification. Si le site ne reflète pas vos changements sur le thème actif, videz la clé :
>
> ```bash
> php artisan cache:forget theme.active
> ```

---

← [Accueil](Home)
