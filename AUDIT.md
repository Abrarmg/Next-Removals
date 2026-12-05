# Next Removals theme audit

Audit date: 2026-12-02. Scope: this repo at commit `75768bb`, plus a read-only fetch of the live homepage (https://nextremovals.com/) for comparison. Line numbers are for this repo. No theme files were changed for this audit.

> Note: the working tree has an uncommitted fix to the stat counters (`front-page.php:272-277`, `page-about-us.php:67,75`). Section 4 describes the **committed** code (`git show HEAD:<file>`), which is what is live. Line numbers are the same in both versions.

> **The live site is not running this exact code.** The live theme folder is `my-theme`, not `next-removals`, and the live `<head>` has a meta description, Open Graph tags, Twitter tags, a second LocalBusiness block and a WebSite block. None of these exist anywhere in this repo, and the live site's REST API lists no SEO plugin (only `gh-deployer`, `wp-rocket` and core). So the live theme probably has code that was never committed here. See Risk 1.

---

## 1. What is printed in `<head>`

`header.php:1-8` prints only: charset (`:4`), viewport (`:5`), XFN profile link (`:6`), then `wp_head()` (`:7`).

| Item | In this repo? | Where / how |
|---|---|---|
| `add_theme_support('title-tag')` | **Yes** | `functions.php:9`. WordPress builds `<title>` as "Page title – Site name", with no custom title per page. |
| `wp_head()` | **Yes** | `header.php:7` (`wp_footer()` is at `footer.php:324`). |
| `<title>` | WordPress core only | Comes from the page title in WP admin, e.g. "about us – Next Removals" on a fresh install. Live shows "House Removals Manchester \| Next Removals", which this repo does not produce. |
| Meta description | **None** | Not in the repo. On live it comes from code not in this repo. |
| Canonical | WordPress core only | `rel_canonical()` via `wp_head()` on single pages and posts. No custom canonical logic. |
| Open Graph | **None** | Present on live, not in this repo. |
| Twitter Card | **None** | Present on live, not in this repo. |
| Meta robots | WordPress core only | Live shows **two** robots tags: core `max-image-preview:large` plus an extra `index, follow` from the code that isn't in the repo. |
| JSON-LD | Homepage only, in `<body>` not `<head>` | `front-page.php:11-38` LocalBusiness and `front-page.php:41-80` FAQPage. Output after `get_header()`, so it sits inside `<main>`. No JSON-LD on any other template: service pages, town pages, FAQ page and blog posts have none. |

JSON-LD details (`front-page.php`):
- `:14` `@type: LocalBusiness` (could be the more specific `MovingCompany`).
- `:18` telephone `+447345889207`.
- `:19-24` address has locality, region and country only: **no `streetAddress`, no `postalCode`, no `geo`.**
- `:25-29` `areaServed` includes Preston and Liverpool, which have no pages and aren't otherwise mentioned.
- `:30-34` `aggregateRating` 5 / 169 reviews. These are self-published ratings with no review source, which Google ignores for LocalBusiness rich results.
- `:35` `openingHours` `Mo-Su 07:00-21:00`. This conflicts with the contact page (see section 2).
- `:41-80` FAQPage has **4** questions, but the visible homepage FAQ (`front-page.php:883+`) has **6** accordion items.
- On live, the homepage has **two LocalBusiness blocks**: one in `<head>` with a street address and phone `+44 7345 889207`, and this one in `<body>` with no street address and phone `+447345889207`. They disagree with each other.

## 2. Hardcoded contact details and business name

Nothing comes from a WordPress setting or the Customizer. Every value below is typed directly into the templates.

**Phone `+44 7345 889207`.** `tel:` links appear 33 times, `wa.me` links 5 times, and the visible text in three formats ("+44 7345 889207", "07345 889207", "Call 07345 889207"):
- `header.php:129,133,224,226,275,277`
- `footer.php:101,103,280,282,285,300`
- `front-page.php:18` (schema), `:124,976,992,994`
- `page-about-us.php:370,372`; `page-contact.php:50,51,78`; `page-faq.php:201,203,225`; `page-services.php:181`; `page-service-areas.php:296,322`
- `page-house-removals-manchester.php:71,73,526,528`; `page-packing-services-manchester.php:71,73,533,535`; `page-commercial-moving-manchester.php:69,410`; `page-furniture-moving-manchester.php:70,463`; `page-same-day-removals-manchester.php:71,73,253,255,420,422`; `page-man-and-van-manchester.php:608,610`
- `template-parts/content-local-removals.php:258,260` (all 5 town pages)
- `assets/js/main.js:133` (quotes drawer), `:489` (WhatsApp confirmation link)
- `wa.link` short links (4) also exist. These can point anywhere and should be checked.

**Placeholder numbers and emails in form fields** (example text only, not real contacts): `front-page.php:170` / `footer.php:183` "07700 900077"; `page-contact.php:122` "07123 456789"; `front-page.php:183` / `footer.php:196` "sarah.taylor@example.com"; `page-contact.php:128` "john@example.com".

**Email**
- `info@nextremovals.com`: `footer.php:106,108`, `page-contact.php:64,65`.
- **Lead recipient is a personal Gmail address hardcoded at `functions.php:138`.** It is visible to anyone who can see this repo, and leads go to a personal inbox rather than a business one.

**Address**
- **No street address or postcode anywhere in the theme.** The only address is the schema locality "Manchester" (`front-page.php:19-24`).
- `page-contact.php:19` H1 says "CONTACT OUR MANCHESTER OFFICE", but no office address is shown.
- Live has `streetAddress` "St Davids court Sherbourne Street, Manchester" in the head schema, which isn't in this repo.

**Opening hours: three different versions**
- `footer.php:114-115`: "Monday to Sunday: 7:00 AM – 9:00 PM" (every page)
- `front-page.php:35` schema: `Mo-Su 07:00-21:00`
- `page-contact.php:53`: "Available 7 days a week: 8am – 8pm" (**conflicts** with the two above)
- `page-contact.php:38`: "within 2 hours during normal business operating hours"

**Business name**
- "Next Removals" appears around 75 times across 19 files.
- Variants: "Next Removals **Ltd**" `footer.php:128` (the only place a limited company is claimed; check this matches Companies House); "Next Removals Manchester" `single.php:98`, `page-about-us.php:229` (image alt/title text); "NEXT REMOVALS COMMITMENT" `page-man-and-van-manchester.php:145`.
- The header and footer logo alt text uses `bloginfo('name')` (`header.php:36-37`, `footer.php:21-22`), so it depends on the WP Site Title setting. The live `og:site_name` is "nextremovals.com", which suggests the live Site Title is set to the domain rather than the business name.

## 3. External images

All 14 are hotlinked from **i.ibb.co** (ImgBB, a free image host). None are in the WordPress Media Library, and none have `width`/`height` or `srcset`. Most file names are untouched WhatsApp exports or stock-image IDs.

| Image | Used at |
|---|---|
| `DHXZttNq/Whats-App-Image-2026-05-20-at-2-08-33-PM.jpg` (**logo fallback**) | `header.php:30`, `footer.php:15` |
| `Nn6hx3kZ/Whats-App-Image-2026-05-29-at-4-54-44-PM.jpg` (homepage hero) | `front-page.php:85` |
| `4gtD69cy/Whats-App-Image-2026-05-20-at-3-04-27-PM.jpg` | `front-page.php:654,656`, `page-about-us.php:85`, `page-house-removals-manchester.php:82`, `template-parts/content-local-removals.php:24` (default for all town pages) |
| `Mk642GZk/Whats-App-Image-2026-05-20-at-3-04-22-PM-1.jpg` | `page-about-us.php:92`, `page-house-removals-manchester.php:276`, `page-man-and-van-manchester.php:464`, `page-same-day-removals-manchester.php:295`, `template-parts/content-local-removals.php:25` |
| `21NDny0N/...3-04-22-PM.jpg` | `front-page.php:696,698` |
| `GQMssZNQ/...3-04-25-PM.jpg` | `front-page.php:668,670` |
| `hJ18LQJv/...3-04-26-PM.jpg` | `front-page.php:724,726`, `page-about-us.php:106`, `page-man-and-van-manchester.php:547`, `page-same-day-removals-manchester.php:400` |
| `jZDMnfGB/...3-04-23-PM.jpg` | `front-page.php:682,684`, `page-about-us.php:99` |
| `35z0dCWm/Chat-GPT-Image-May-31-2026-12-22-26-PM.png` (**AI-generated**, shown as "Families and businesses trusting…") | `front-page.php:710,712`, `page-about-us.php:229` |
| `qF3b2Qwk/12404.jpg` (stock) | `front-page.php:356,440`, `page-furniture-moving-manchester.php:80`, `page-man-and-van-manchester.php:131`, `page-services.php:37,61` |
| `sd1qywtN/18194.jpg` (stock) | `front-page.php:384`, `page-man-and-van-manchester.php:266`, `page-packing-services-manchester.php:82`, `page-same-day-removals-manchester.php:263`, `page-services.php:45`, `home.php:80,153`, `archive.php:80,153`, `single.php:97` |
| `Y75bs8gx/66036.jpg` (stock) | `front-page.php:412`, `page-commercial-moving-manchester.php:79`, `page-services.php:53` |
| `vCxFqRKf/image.png` | `front-page.php:496`, `page-man-and-van-manchester.php:81`, `page-services.php:77`, `home.php:185`, `archive.php:185`, `single.php:97` |
| `RVLgMGn/23769.jpg` (stock) | `front-page.php:468`, `page-same-day-removals-manchester.php:85`, `page-services.php:69`, `home.php:217`, `archive.php:217` |

Other external links (not images): wa.me / wa.link (WhatsApp), council and gov.uk parking-permit links in the town pages, Facebook and Instagram in the footer.

## 4. Stat counters (why they showed 0)

**Markup (committed version)**
- `front-page.php:272` `<p class="… counter-up" data-target="100" data-suffix="%">0%</p>` + `:273` "Satisfaction Guaranteed"
- `front-page.php:276` `<p class="… counter-up" data-target="2400" data-suffix="+">0+</p>` + `:277` "Houses Relocated"
- `page-about-us.php:67` `counter-up data-target="100" data-suffix="%"` → "0%" "Local Team"; `:75` `counter-up data-target="5"` → "0 ★★★★★" "Direct Reviews"

**JS:** `assets/js/main.js`
- `:783-816` `countUp(el)` animates from 0 to `data-target` over 1.5 s.
- `:842-861` grid observer: reveals children of the grids listed at `:864-874` (including `#why-choose .grid-cols-2` and `#about-metrics-grid`), then calls `countUp`.
- `:895-908` a second IntersectionObserver for any other `.counter-up` (50% visible).
- `:758` adds `body.animate-ready`. CSS at `style.css:301-384` then hides `.trust-scale-item` (opacity 0, scale 0.85) until JS adds `.revealed`.

**Why they display 0**
1. **The real numbers aren't in the HTML.** The page source literally says `0%` and `0+`, and the real values exist only in `data-target` attributes. Anything that doesn't run this JS sees 0: Google's initial crawl, link previews, screenshot tools, and visitors whose JS fails or is slow.
2. **On live, WP Rocket delays the JS (confirmed).** The live page has `<meta name="generator" content="WP Rocket 3.18.2" data-wpr-features="wpr_delay_js wpr_defer_js …">`, and `main.js` and Lucide are rewritten to `type="rocketlazyloadscript"`. WP Rocket's "Delay JavaScript execution" doesn't run `main.js` until the visitor scrolls, taps or moves the mouse. Until then the counters stay at 0 (and all Lucide icons are blank `<i>` tags). This is the main cause on the live site.
3. Old browsers without IntersectionObserver never run `countUp` (`:819` gate).

The uncommitted fix in the working tree replaces these with static values (5.0 ★ / 169 reviews, 2,400+, 100%, 5.0 ★) and removes the `counter-up` class.

## 5. Quote forms

| Form | Markup | JS handler |
|---|---|---|
| Hero form `#hero-quote-form` | `front-page.php:148-226` | `main.js:361-509` via `:513-514` |
| Popup form `#global-quote-form` (every page) | `footer.php:161-240` | `main.js:361-509` via `:510-511` |
| Contact page `#contact-page-form` | `page-contact.php:114+` | inline `<script>` at `page-contact.php:183+` |
| Newsletter `#newsletter-form` | `home.php:264`, `archive.php:264` | inline `home.php:279+`, `archive.php:279+`: **sends nothing**, just changes the button to "Subscribed!" |
| Blog comment `#comment-form` | `single.php:187` | inline `single.php:255+`: **sends nothing**, shows `alert('Your comment is awaiting moderation.')` |

**Where the data goes**
- JS posts `FormData` to `admin-ajax.php` with `action=next_removals_submit_quote` (`main.js:430-452`, `page-contact.php:204-224`).
- PHP handler `functions.php:122-169`: sanitises the fields and requires only name and email (`:133`). It sends an HTML `wp_mail` to the hardcoded Gmail (`:138`, `:154`), sends an auto-reply to **whatever email was entered** (`:164`), and returns JSON. Registered for logged-out visitors at `:172`.
- **No nonce, honeypot, CAPTCHA or rate limit.** Anyone can POST to `admin-ajax.php` and have the site email any address. That is spam abuse and can damage the domain's email reputation.
- **No record is kept.** Leads aren't saved to the database. If `wp_mail` fails (no SMTP is configured in the theme), the lead is lost.
- **The success screen ignores the result.** The `fetch` result is only `console.log`ged (`main.js:446-451`), and the success modal opens after a fixed `setTimeout(…, 950)` (`main.js:405`, `:504`) whether the request worked or not. The phone number isn't checked on the server.

**"Formulating Logistics Range…"**
- This is the loading label inside the submit button: `front-page.php:223`, `footer.php:237`.
- It is shown during a **fake** 950 ms delay (`main.js:404` "Simulate industrial response calculation latency"). No calculation actually happens.

**localStorage "My Requested Quotes" panel**
- Drawer markup: `header.php:237-280`, heading at `:251`, disclaimer at `:262` ("estimates are saved locally on your device based on Manchester average rates").
- Storage: `main.js:8-25` uses the key `next_removals_quotes`. Each submission saves the **name, phone, email, both postcodes and move date** (`main.js:410-425`, `:455-458`) with no expiry.
- Every saved quote gets the same made-up estimate of **£180–£295** (`main.js:406-407`), shown at `main.js:124`, regardless of home size or distance.
- Opening the drawer depends on buttons `#estimates-btn`, `#mobile-estimates-btn` and `#mobile-saved-estimates-trigger` (`main.js:161`, `:174-180`). **None of these exist in the markup**, so the panel can't be opened, but personal data is still written to localStorage on every submission.
- Rendering uses `innerHTML` with user-entered values (`main.js:76-130`), a minor self-XSS risk.

## 6. Scripts and styles loaded

All enqueued in `functions.php:46-68` and loaded on **every page**; nothing is conditional.

| Asset | Source | Notes |
|---|---|---|
| `assets/css/style.css` | local, `:48` | Precompiled **Tailwind v4.3.0** (85 KB, minified, one line). No Tailwind CDN and no build source in the repo. |
| `style.css` | local, `:51` | Theme header and hand-written nav and animation CSS. |
| Google Fonts (Montserrat, Poppins, JetBrains Mono) | `fonts.googleapis.com`, `:54` | **Loaded twice**: enqueued here *and* via `@import` at the top of `assets/css/style.css` (with different weights). Live shows two font stylesheet links. Google Fonts from Google's servers also carries a UK GDPR consideration. |
| Lucide icons 0.469.0 | `unpkg.com`, `:57` | Icons are empty `<i data-lucide>` tags until this script runs. There is no fallback if unpkg is down, and with WP Rocket's delay they stay blank until the visitor interacts. |
| `assets/js/main.js` | local, `:60` | Depends on Lucide. `wp_localize_script` sets `nextRemovalsSettings` (`:63-67`). |
| Inline `<script>` | `page-contact.php:183`, `home.php:279`, `archive.php:279`, `single.php:255` | Per-page form handlers (see section 5). |
| JSON-LD | `front-page.php:11`, `:41` | Homepage only. |
| WP core | `wp-emoji-release.min.js`, etc. | Default core output, not disabled. |

On live, WP Rocket also minifies, defers and delays JS, lazy-loads images and iframes, and minifies CSS.

## 7. Heading structure

| Template | H1 | H2 | H3 | Notes |
|---|---|---|---|---|
| `front-page.php` | 1 (`:105` "House Removals Manchester.") | 9 | 13 | Also 6 H4. **Same H1 topic as `page-house-removals-manchester.php`** (keyword cannibalisation). |
| `page-house-removals-manchester.php` | 1 (`:21`) | 9 | 14 | |
| `page-packing-services-manchester.php` | 1 (`:21`) | 9 | 14 | |
| `page-commercial-moving-manchester.php` | 1 (`:21`) | 6 | 12 | |
| `page-furniture-moving-manchester.php` | 1 (`:21`) | 6 | 9 | |
| `page-same-day-removals-manchester.php` | 1 (`:21`) | 7 | 13 | |
| `page-man-and-van-manchester.php` | 1 (`:28` "MAN & VAN SERVICE") | 10 | 18 | H1 doesn't mention Manchester. |
| `page-about-us.php` | 1 (`:23`) | 5 | 8 | |
| `page-services.php` | 1 (`:18`) | 1 | 4 | |
| `page-service-areas.php` | 1 (`:26` "AREAS WE COVER") | **0** | 7 | Skips from H1 straight to H3. |
| `page-contact.php` | 1 (`:18-19` "CONTACT OUR MANCHESTER OFFICE") | 1 | 3 | |
| `page-faq.php` | 1 (`:22`) | 3 | 1 | |
| Town pages (`page-house-removals-{salford,stockport,altrincham,bolton,oldham}.php`) | via partial: `content-local-removals.php:39` "House Removals {Area}" | 5 | 2 | |
| `home.php` / `archive.php` | 1 (`:18`, PHP-built) | 1 | 4 | |
| `single.php` | 1 (`:54`) | **0** | 9 | Also 2 H4; post body headings come from WP content. |
| `index.php` | **0** | 2 | 0 | Fallback template has no H1. |
| `404.php` | 1 (`:17` "404") | 1 | 0 | |

**Headings on every page:** `header.php:251` "My Requested Quotes" is an **H2 that comes before every page's H1** in the HTML (inside the hidden drawer). `footer.php` adds 4 H3s to every page, including the success modal "Free Quote" at `footer.php:266`.

**Repeated H2 text:** "Frequently Asked Questions" (`front-page.php:886`, `content-local-removals.php:208`, so on all 5 town pages); "Areas We Cover" (`page-about-us.php:273`, `page-furniture-moving-manchester.php:297`); "Related Removals Services" (`page-house-removals-manchester.php:370`, `page-packing-services-manchester.php:368`); "Subscribe to Moving Guides & Tips" (`home.php:257`, `archive.php:257`). The five town pages share an identical heading skeleton, with only the area name swapped in.

**FAQ markup**
- Pattern: `<button class="accordion-trigger">` (or `.faq-accordion-btn`) plus a hidden `<div>` (`.accordion-content max-h-0 opacity-0` or `.faq-accordion-content hidden`), toggled by `main.js:517-560`.
- **No `aria-expanded`/`aria-controls`, and questions aren't headings.** Answers are hidden with CSS but remain in the HTML, which is fine for SEO.
- Locations: `front-page.php:883+` (6 items); `page-faq.php:76+` (12 items in a PHP `$faqs` array, with category tabs `:56-68` and search in `main.js:685+`); `content-local-removals.php:217-227` (from `$args['faqs']`); every Manchester service page except same-day.
- **FAQPage schema exists only on the homepage**, and only for 4 of its 6 questions. The FAQ page, service pages and town pages have no FAQ schema.

## 8. Hardcoded templates vs editable WordPress content

| Page(s) | Editable in WP admin? |
|---|---|
| Homepage, About, Services, Service Areas, Contact, FAQ, all 6 Manchester service pages, all 5 town pages | **No.** None of these templates call `the_content()` or read any post meta, option or Customizer setting. All copy, headings, FAQs, images, prices and contact details are in the PHP files. The WP page only has to exist so its slug picks the template, and anything typed into its editor is ignored. Each also declares a `Template Name:`, so they appear in the page-template dropdown too. |
| Blog index (`home.php`), archives (`archive.php`), posts (`single.php`), fallback (`index.php`) | **Yes**: standard loop with `the_title()` / `the_content()`. **But:** `home.php`/`archive.php` show **hardcoded fake post cards** when no posts exist (`home.php:146+` "Fallback premium layout"), and `single.php:29-73` swaps in **made-up author names and dates** ("David Henderson", "Sarah Jenkins", May 2026) and hardcoded images when the URL contains `manchester-moving-checklist-guide` or `clever-packing-secrets-relocation-hacks`. |
| Header/footer navigation | Hardcoded `home_url()` links (`header.php:59-122`, `:166+`). A `primary` menu location is registered (`functions.php:24`) and a walker exists (`functions.php:73`), but the header doesn't use them. |
| Logo | Uses the WP Custom Logo if one is set (`header.php:26-28`), otherwise the ImgBB image. |
| Redirects | Hardcoded 301 map in `functions.php:177-210`. |

---

## Risks, in priority order

1. **The repo doesn't match live.** Live runs `my-theme` with a meta description, OG/Twitter tags, a head LocalBusiness block with a street address, a WebSite block and an extra robots tag, none of which are in this repo. Deploying this repo (there is a `gh-deployer` plugin on live) could **wipe the live meta descriptions, social tags and address schema**. Pull the live theme into git before any deploy.
2. **Leads can be lost without anyone knowing.** The success modal shows whether or not the AJAX request worked; leads aren't saved to the database; they go to one personal Gmail address with no SMTP configured in the theme. Any email delivery failure means lost bookings.
3. **The quote endpoint can be abused for spam.** No nonce, honeypot or rate limit, and the auto-reply goes to any submitted address (`functions.php:164`). Bots can make the domain send spam, hurting email deliverability for genuine lead and customer emails.
4. **Contact details are inconsistent (local SEO).** There is no street address or postcode on any page. Hours are listed three ways (7–9 in the footer and schema, 8–8 on the contact page). The phone is written in different formats. Live has two LocalBusiness blocks that disagree, and "Ltd" appears only in the footer. This undermines matching with the Google Business Profile.
5. **WP Rocket's "Delay JS" breaks first view.** Counters show 0 and all Lucide icons are blank until the visitor interacts, which also causes layout shift. Either exclude `main.js`/Lucide from delay, or keep putting final values in the HTML (as the counter fix does) and use inline SVG icons.
6. **Personal data is stored in the browser with misleading fake prices.** Name, phone and email are kept in localStorage forever, alongside a made-up £180–£295 "estimate" for every move, in a drawer no one can open. This is a GDPR and consumer-protection exposure for no benefit.
7. **Keyword cannibalisation and thin town pages.** The homepage and `/house-removals-manchester/` both have the H1 "House Removals Manchester". The five town pages share one template with identical structure. The man-and-van H1 doesn't mention Manchester. There's no FAQ schema outside the homepage and no structured data on service or town pages.
8. **Image hosting and trust.** All images, including the logo fallback and hero, are hotlinked from free ImgBB with no width/height, srcset or Media Library copy. If ImgBB removes them the site breaks; there's also a CLS/LCP cost. An AI-generated image is presented as real customers, stock-image licences are unverified, and the blog shows made-up authors and placeholder posts. All of this hurts E-E-A-T and trust.
9. **Fake forms.** The newsletter and comment forms show success but send nothing, so visitors think they've subscribed or commented.
10. **Nothing can be edited in WP admin.** Every marketing page needs a code change to edit copy or contact details, and the phone number is repeated in around 40 places across 20 files. Any change to it risks leaving inconsistent copies.
11. **Minor:** Google Fonts loaded twice; `index.php` has no H1; a hidden H2 ("My Requested Quotes") comes before the H1 on every page; FAQ accordions lack `aria-expanded`; the CSS can't be rebuilt (only precompiled Tailwind is in the repo); the quotes drawer builds HTML from user input with `innerHTML`.
