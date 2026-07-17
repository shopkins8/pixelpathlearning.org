# PixelPath — PHP export

Drop the whole `php-export/` folder into your PHP server's web root (or a subfolder).

## Pages
- `index.php` — Homepage
- `courses.php` — Courses (search + category filter, vanilla JS)
- `pricing.php` — Pricing (monthly/annual toggle, vanilla JS)
- `login.php` — Log in (split-screen; standalone layout, no shared nav)

## Shared partials (`partials/`)
- `header.php` — `<!DOCTYPE>`, `<head>`, fonts, base styles, and the semantic
  `<header class="site-header"><nav class="nav-primary">…</nav></header>`.
  Set `$pageTitle` and `$active` ('home' | 'courses' | 'pricing') before `include`.
- `footer.php` — closes the page frame and body.

## Logo
Rendered as a real image: `assets/pixelpath-logo.png`, wrapped in
`<a class="site-brand" href="index.php"><img …></a>` (and `.brand-logo` on login).
To regenerate at a different size, re-export from the source lockup.

## Navigation markup
Semantic `<nav>` → `<ul>` → `<li>` → `<a>`. The active link gets `class="is-active"`;
the CTA is `class="nav-cta"`, the log-in link `class="nav-login"`.
