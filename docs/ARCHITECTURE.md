# Corvane WordPress site: how it works (interview notes)

A walkthrough of the WordPress project based on the actual files, written so you can explain it confidently.

---

## 1. Architecture in one paragraph

This is a standard WordPress install. All the design lives in a **child theme** called `corvane`, built on the free default theme **Twenty Twenty-Five**. Twenty Twenty-Five is a **block theme**: its pages are assembled from Gutenberg blocks, not PHP templates full of HTML. My child theme overrides the colours, fonts and spacing (`theme.json`), the header and footer (template parts), the page layout (templates), and adds reusable **block patterns** for every section. The five pages are ordinary WordPress pages whose content is made of those patterns, so they stay editable in the block editor. The site runs locally in Docker (WordPress + MariaDB). WP-CLI scripts install everything automatically.

```
WordPress core ── Twenty Twenty-Five (parent) ── corvane (child theme)
                                                   ├── theme.json     design tokens
                                                   ├── parts/         header, footer
                                                   ├── templates/     page, front-page
                                                   └── patterns/      reusable sections
Pages (Home, About, Services, Portfolio, Contact) = blocks + patterns, stored in the database
Contact Form 7 plugin ── form ──> wp_mail ──> Mailpit (local email catcher)
```

## 2. Why a child theme?

- Updates to the parent theme won't wipe out my changes.
- I only override what I need. Everything else (fonts, the 404 template, block styles) is inherited.
- `style.css` declares `Template: twentytwentyfive`. That one line is what makes it a child theme.

## 3. `theme.json`: the design system

`theme.json` is the single source of truth for design tokens. WordPress turns it into CSS custom properties and into the options editors see in the sidebar.

- **Palette:** nine colours (`base`, `contrast`, `accent-1` coral … `accent-6` line). I reused Twenty Twenty-Five's slug names, so the parent's templates automatically pick up my colours.
- **Typography:** fluid font sizes (`clamp()` is generated for me) and Manrope from the parent theme, so no external font requests.
- **Spacing scale:** `spacingSizes` 20–80, used in blocks as `var:preset|spacing|70`, which becomes `var(--wp--preset--spacing--70)`.
- **Layout:** `contentSize` 760px for text and `wideSize` 1240px for wide sections.
- **Element styles:** headings, links and buttons (pill shape, hover turns coral). Every button on the site gets this without extra CSS.
- `appearanceTools: true` turns on border, spacing and other controls in the editor.

**Interview line:** "Changing one hex value in `theme.json` re-themes the whole site, in the editor and on the front end."

## 4. Templates and template parts

- `parts/header.html`: a sticky header with the **Site Title** block, the **Navigation** block (`overlayMenu: "mobile"` gives a hamburger menu on small screens automatically) and a "Start a project" button.
- `parts/footer.html`: three columns (about, links, contact) and a bottom bar with a note that the agency is fictional.
- `templates/page.html` and `templates/front-page.html`: header part, a full-width `post-content` block, footer part. Patterns handle their own spacing and width, so the template stays minimal.

Both are plain HTML files containing **block markup** (`<!-- wp:group {...} -->`). WordPress parses those comments into blocks. Editors can change them visually under **Appearance → Editor**.

## 5. Block patterns

Patterns live in `patterns/*.php`. The comment header (`Title`, `Slug`, `Categories`) registers them automatically, with no PHP registration code needed. Because they're PHP, they can use variables and loops:

- `services-grid.php` loops over a `$services` array to output six cards.
- `featured-work.php` and `work-grid.php` both read case-study data from one function, `corvane_works()` in `functions.php`, so the data is defined once.
- Image URLs use `get_stylesheet_directory_uri()`, so they work on any domain.

Pages reference patterns with `<!-- wp:pattern {"slug":"corvane/hero"} /-->`. When an editor opens the page, the editor expands the pattern into normal blocks they can edit.

## 6. `functions.php`

Kept deliberately small:
1. Enqueues the child `style.css` on the front end.
2. `add_editor_style()` loads the same CSS in the editor, so editors see what visitors see.
3. Registers a "Corvane" pattern category.
4. Defines `corvane_works()`, the fictional case-study data.

All hooks use anonymous functions and the file exits early if `ABSPATH` isn't defined, the standard guard against direct access.

## 7. Custom CSS (`style.css`)

Only what `theme.json` can't express: the sticky header's blur, card hover lift, image zoom on hover, the coral dot before the site title, FAQ (`details`) styling, Contact Form 7 field styling, focus outlines, and a `prefers-reduced-motion` block that switches animations off.

## 8. Contact form

- **Contact Form 7** (free) renders the form. `scripts/cf7-form.php` creates it with labelled fields: name, email, company, a service select, and a message with a minimum length. Required fields use CF7's `*` syntax, which validates on the server.
- The contact page embeds it with the `[contact-form-7]` shortcode inside a Shortcode block.
- **Local email:** the must-use plugin `mu-plugins/corvane-local-mail.php` hooks `phpmailer_init` to send mail over SMTP to **Mailpit**, so submissions can be tested at `localhost:8025`. It only activates when `CORVANE_SMTP_HOST` is defined (in `docker-compose.yml`), so it's harmless anywhere else.

## 9. Local environment and automation

- `docker-compose.yml` runs four services: `db` (MariaDB 11), `wordpress` (Apache + PHP), `cli` (WP-CLI) and `mailpit`. The theme folder is **bind-mounted**, so edits on disk show up immediately.
- `scripts/setup.sh` (WP-CLI) waits for the database, installs WordPress, sets permalinks to `/%postname%/`, activates the theme, installs Contact Form 7, deletes sample content, creates the form, creates or updates the five pages from `content/*.html`, and sets Home as the front page. It's **idempotent**: running it again updates instead of duplicating.
- `scripts/export-for-localwp.ps1` exports the database and `wp-content` into a zip that LocalWP can import.

## 10. Responsive and accessible

- Columns blocks stack automatically on mobile, and grid groups use `minimumColumnWidth` so cards wrap naturally.
- The Navigation block provides an accessible mobile menu.
- Fluid type via `clamp()`, so headings scale between phone and desktop.
- Labelled form fields, visible focus styles, alt text on artwork, one `h1` per page, and reduced-motion support.
- I validated every page and template part in the block editor: no "invalid block" warnings.

## 11. Trade-offs

- **Gutenberg instead of Elementor:** faster pages, no page-builder lock-in, native to WordPress. (I use Elementor at work and could build the same site with it.)
- **Local hosting:** zero cost. Free WordPress.com plans don't allow custom themes or plugins.
- **Fictional content** is clearly labelled, to avoid presenting fake clients as real.

---

## Interview questions and answers

**1. What's the difference between a classic theme and a block theme?**
Classic themes build pages with PHP template files (`header.php`, `page.php`) and use the Customizer. Block themes use HTML templates made of blocks plus `theme.json`, and everything (header, footer, templates) is editable in the Site Editor. Corvane is a block child theme.

**2. Why did you create a child theme instead of editing Twenty Twenty-Five?**
Edits to a parent theme are lost when it updates. A child theme inherits everything and overrides only what I change. It's declared with `Template: twentytwentyfive` in `style.css`.

**3. What is `theme.json` and what did you put in it?**
It's the configuration file for block themes: the colour palette, font sizes, spacing scale, layout widths, and default styles for elements like headings, links and buttons. WordPress generates CSS variables from it and uses it to populate the editor's design controls.

**4. What are block patterns and why did you use them?**
Pre-designed groups of blocks that editors can insert and then edit. I built hero, stats, services, process, work and CTA patterns so every page is assembled from consistent, on-brand sections, and new pages can reuse them.

**5. Synced vs unsynced patterns?**
Synced patterns (formerly reusable blocks) update everywhere when edited once. Unsynced patterns are copied in and become independent blocks. My theme patterns are unsynced, so each page's text can differ.

**6. How do you register a pattern?**
Put a PHP file in the theme's `patterns/` folder with a header comment containing `Title`, `Slug` and `Categories`. WordPress registers it automatically. `register_block_pattern_category()` adds my "Corvane" category.

**7. How does the mobile menu work?**
The core Navigation block with `overlayMenu: "mobile"` shows a hamburger button on small screens, opening an accessible overlay with focus management. No custom JavaScript needed.

**8. How is the contact form set up, and how did you test it locally?**
Contact Form 7 with required fields and email validation. Locally there's no mail server, so a must-use plugin routes `wp_mail` through SMTP to Mailpit. I submitted the form and confirmed the email arrived in Mailpit.

**9. What is a must-use plugin?**
A PHP file in `wp-content/mu-plugins`. It loads automatically before normal plugins and can't be deactivated from the admin. That's good for environment-specific behaviour like my local mail routing.

**10. What does WP-CLI do in this project?**
It automates setup from the command line: installing WordPress, setting options and permalinks, activating the theme, installing plugins, creating pages from block-markup files, and setting the front page. One command rebuilds the whole site reproducibly.

**11. How would you make this site faster?**
It's already light (no page builder, one small plugin, SVG images, no external fonts). Next steps: page caching (a free plugin or server cache), loading CF7 assets only on the contact page, and an image CDN if photos are added.

**12. How do you make WordPress sites accessible?**
Semantic heading order, alt text, labelled form fields, sufficient colour contrast in the palette, visible focus states, keyboard-accessible menus (the Navigation block handles this), and respecting reduced-motion preferences.

**13. Elementor vs Gutenberg: when would you choose each?**
Elementor is quick for visual, drag-and-drop builds and is common with clients. I use it at work. Gutenberg is native, lighter and future-proof, with no plugin lock-in. For a new site focused on performance and long-term editing, I'd choose Gutenberg and a block theme.

**14. How would you deploy this to a real host?**
Upload the `corvane` theme folder, install Contact Form 7, and import the content (WordPress export/import or a migration plugin), then update the site URL. Configure a real SMTP service for email. The mu-plugin turns itself off when `CORVANE_SMTP_HOST` isn't defined.

**15. What's the WordPress template hierarchy, and how does it apply here?**
WordPress picks the most specific template available. For the homepage set as a static front page it uses `front-page.html` first; for other pages `page.html`. My child theme provides both, and anything missing (like `404.html`) falls back to the parent theme.

**16. How do you secure a WordPress site?**
Keep core, themes and plugins updated; use strong admin credentials and limit login attempts; use only well-maintained plugins (just one here); never edit core; escape output in templates (my patterns use `esc_html`, `esc_attr` and `esc_url`); regular backups.
