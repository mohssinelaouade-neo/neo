# Site templates

Two finished WordPress themes, built Dec 2026, with every SEO fix from the audit already in.

| Template | Look | Used on |
| --- | --- | --- |
| `templates/purple-space` | Black space background, glowing purple planet hero, bold italic headings (Poppins) | iptvsmartersproservice.us |
| `templates/green-stadium` | Black and green, night-stadium photo hero, heavy headings (Archivo Black + Montserrat) | tivimateiptvprovider.com |

Each folder has `theme/` (the WordPress theme, including `sync.php`) and `content.example.json` (pages, posts, FAQ, menus, redirects in the format `sync.php` reads).

## Start a new site
1. Copy one template's `theme/` into a new branch `site-<domain>` and write a new `content.json` for the new keyword.
2. In `theme/functions.php` change the brand strings (SP_BRAND, WhatsApp default message, plan message wording). Prices and the WhatsApp number come from `sp_plans()` and `SP_WA_NUMBER`.
3. In `front-page.php` rewrite the copy for the new keyword. Keep one H1, the section order and the class names.
4. Pick new Unsplash photos (free license) for the hero, the 5 covers and the split/FAQ photos so sites don't share images.
5. `python3 tools/manifest.py <repo> <YYYYMMDDHHMM>`, commit, push, then open `https://<domain>/?sp_sync=run&x=<random>`.

## Preview locally
`python3 tools/render.py <repo> <domain> front-page.php out/index.html` then `python3 tools/shot.py out/index.html shot.png 1280 800` (390 for mobile). Remote images and Google Fonts don't load offline.

## Fixes already included
- Thin archives (category, tag, author) are noindex and out of the sitemaps; users sitemap removed.
- Archive H1 strips HTML (no raw `<span>`).
- Stylesheet version = file time, so browsers never keep an old cached CSS.
- Menu never wraps; mobile menu below 1180px.
- Plan cards: Standard / Elite / 2–4 devices tabs, each card has features and a WhatsApp order button with the plan prefilled.
- No third-party brand logos, movie posters or fake reviews; the review slot shows a "how a test-first order looks" phone walkthrough.
