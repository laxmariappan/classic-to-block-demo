# Classic to Block Theme Demo

Teaching demo for the **"From Classic to Block Theme"** course.

Two minimal WordPress themes with identical visual output — different structure entirely.

## Themes

| Theme | Type | Purpose |
|---|---|---|
| `classic-demo/` | Classic (PHP) | The before |
| `block-demo/` | Block (FSE) | The after |

## What's covered

### Class 1–2: Core Differences
- How templates load (PHP includes vs block comments)
- How colors are defined (hardcoded CSS vs `theme.json`)
- How nav menus work (`register_nav_menus` vs Navigation block)
- Which files disappear in the conversion — and why

### Class 3: Templates, Template Parts, Patterns & Style Variations
- **Templates** — `templates/*.html` for each page type (index, single, page, archive, 404, search)
- **Template Parts** — `parts/header.html` and `parts/footer.html` shared across templates
- **Patterns** — `patterns/*.php` file-based patterns with metadata headers
- **Style Variations** — `styles/*.json` for one-click theme skins (Dark, Warm)

## Theme Structure (block-demo)

```
block-demo/
  templates/
    index.html      ← blog index (fallback)
    single.html     ← single post
    page.html       ← static page
    archive.html    ← category / tag / date archive
    404.html        ← not found
    search.html     ← search results
  parts/
    header.html
    footer.html
  patterns/
    hero.php        ← full-width hero section
    cta-row.php     ← two-column call-to-action
  styles/
    dark.json       ← dark color scheme
    warm.json       ← warm/earthy color scheme
  theme.json
  style.css
  functions.php
```

## Usage

Drop either theme folder into `wp-content/themes/` and activate from WP Admin.

`block-demo` requires WordPress 6.0+. Style variations require WordPress 6.0+.
