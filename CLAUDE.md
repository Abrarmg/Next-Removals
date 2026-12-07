# Next Removals theme

Custom WordPress theme for **nextremovals.com**, a removals company in Manchester. The theme is hand-coded PHP templates; there is no page builder.

**Current goal:** local SEO and conversion fixes.

## Rules

- Change only the files the task names. If another file genuinely needs to change, say so and ask first.
- Never edit WordPress core or plugins. All work happens inside this theme.
- Escape all output: `esc_html()` for text, `esc_attr()` for attributes, `esc_url()` for URLs. This applies to hard-coded strings echoed through PHP too.
- Prefix new PHP functions with `nr_`. Existing `next_removals_*` functions stay as they are: they are wired to hooks and to the `next_removals_submit_quote` AJAX action used by `assets/js/main.js`, so renaming them breaks things.
- Keep existing URLs unchanged. Page slugs, links in `header.php`/`footer.php`, and the redirect map in `functions.php` must keep resolving to the same pages.
- Add no new plugin dependencies unless the task says so.
- After each task, list the files changed and how to verify the change (which URL to open, what to look for).

## Theme structure

**Templates** (WordPress picks these by page slug, so the slug must match the file name)
- `front-page.php`: homepage, including the LocalBusiness and FAQPage JSON-LD.
- `page-<slug>.php`: one template per page, e.g. `page-about-us.php`, `page-services.php`, `page-faq.php`, `page-contact.php`, `page-service-areas.php`.
- Service pages: `page-{house-removals,packing-services,commercial-moving,furniture-moving,same-day-removals,man-and-van}-manchester.php`.
- Town pages: `page-house-removals-{salford,stockport,altrincham,bolton,oldham}.php`. These are thin wrappers that pass content to the shared partial below.
- `home.php` (blog index), `single.php`, `archive.php`, `index.php`, `404.php`.
- `header.php` / `footer.php`: navigation, the quote popup modal, and the footer. Menu links are hard-coded with `home_url()`.
- Note: the template list in `README.md` is out of date; trust the files.

**Partials**
- `template-parts/content-local-removals.php`: shared layout for the town pages. Content comes in through `get_template_part()` `$args` (area name, intro copy, neighbourhoods, FAQs, images).

**PHP logic** (`functions.php`)
- Theme setup, asset enqueueing, the header menu walker class, the AJAX quote-form handler (`wp_ajax_next_removals_submit_quote`), and legacy URL redirects (`next_removals_custom_redirects`).

**JS** (all enqueued in `functions.php` with `'strategy' => 'defer'`)
- `assets/js/icons.js`: built Lucide subset (only the icons the theme uses; `window.lucide.createIcons()`). Icons are `<i data-lucide="name">` elements. After adding a new icon name, run `npm run build:icons`.
- `assets/js/main.js` (every page): mobile menu, quote buttons, sticky header, scroll-reveal animations.
- `assets/js/tracking.js` (every page): first-touch attribution, phone/WhatsApp click events, sticky mobile bar.
- `assets/js/quote-form.js`: enqueued by `partials/quote-form.php`, so only on pages that show the form.
- `assets/js/gallery.js` (front page) and `assets/js/filters.js` (Service Areas and FAQ pages).
- `assets/js/hero-sequence.js` (front page): scroll-linked van sequence in `partials/hero-sequence.php`; frames in `assets/sequence/van/{lg,sm}`. It creates the canvas and loads frames only after the first scroll/interaction (keeps Lighthouse TBT at 0). Exclude it from WP Rocket's Delay JS.

**CSS** (build step: `npm install` once, then `npm run build`)
- `assets/css/style.css` is the ONLY stylesheet and is generated: purged Tailwind v4 from `assets/css/src/tailwind.css`, plus `assets/css/src/base.css` (self-hosted `@font-face` rules and metric-matched fallback fonts) plus the theme's `style.css`. Never edit it by hand.
- Only utility classes found in the theme's PHP/JS files are generated, so run `npm run build:css` after adding a class to a template or editing `style.css`. Commit the built files (`assets/css/style.css`, `assets/js/icons.js`, `assets/fonts/`) so the live site needs no npm.
- `style.css` (theme root) holds the theme header plus hand-written CSS; it is compiled into the stylesheet above, not enqueued on its own.
- Fonts are self-hosted WOFF2 in `assets/fonts` (Poppins, Montserrat, JetBrains Mono; copied from @fontsource by `npm run build:fonts`). Poppins 600 is preloaded in `nr_preload_assets()`, which also preloads the hero image.
