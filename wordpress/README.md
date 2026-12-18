# Answer Fern WordPress

For a short hosting and import checklist, see [HANDOVER.md](HANDOVER.md).

The local installation runs WordPress, Elementor and MariaDB in Docker. The UK and EU pages share a responsive theme and have independently editable content. Header and footer designs are saved as Elementor templates under Templates. Page content is edited under Pages → Edit with Elementor. The hero image, headings, copy and actions are separate widgets. The illustrative conversation and workflow panels are Elementor HTML widgets, so their text and markup can be edited in the visual builder's HTML panel.

Editors can change a page's SEO title and meta description in its **Answer Fern search appearance** box in the WordPress page editor. WordPress supplies the canonical URL and XML sitemap; the theme pairs matching UK and EU pages with `en-GB` and `en` alternate links. The virtual `robots.txt` advertises the sitemap.

## Local setup

From the repository root, build the static source with `python build.py` in the project virtual environment, then run `python wordpress/export.py` to regenerate the import data. Start the containers with `docker compose -p answerfern-wp -f wordpress/compose.yml up -d`.

For a fresh installation run the following commands using the same Compose prefix and `run --rm cli` for each command.

1. `wp core install --url=http://127.0.0.1:8765 --title="Answer Fern" --admin_user=fernadmin --admin_password=YOUR_LOCAL_PASSWORD --admin_email=info@ictlondon.co.uk --skip-email`
2. `wp plugin install elementor --activate`
3. `wp theme activate answerfern`
4. `wp rewrite structure '/%postname%/'`
5. `wp eval-file /seed.php`

The importer upgrades pages and templates created by earlier seed versions through version 15 once. Review Elementor edits before rerunning it because an upgrade replaces the seeded layout. The class migration is only needed for installations created with the initial import.

## Production

Run `python3 wordpress/package.py` from the repository root. It creates `wordpress/build/answerfern-theme.zip` for **Appearance → Themes → Add New → Upload Theme** and `wordpress/build/answerfern-import.zip` containing the seed and content data. Use PHP and MariaDB capable WordPress hosting, install Elementor, upload and activate the theme, and run the seed script with WP-CLI after extracting its bundle so `seed.php` and `content.json` sit together. Alternatively migrate the local WordPress database and theme using a WordPress migration tool that updates URLs and serialized data. Set the production home and site URLs, use unique credentials, enable HTTPS and configure backups.

To publish a new blog guide without GitHub, create a **Page** in WordPress, choose **UK Guides** or **EU Guides** as its parent, edit it with Elementor, fill the search appearance box, and publish. The corresponding regional Guides page lists published child pages automatically.

The homepage conversation player contains a recorded UK or EU call with working play, pause and seek controls. The regional Try Fern pages contain playable booking examples; the full interactive trial from the static site has not yet been ported to WordPress. Each pricing page has a working connected-call estimator. Its per-30-second rates can be changed in the page editor's **Answer Fern cost estimator rates** box; update the visible Elementor plan text at the same time.

The public CTA leads to **Book a call** at `/uk/book-call/` or `/eu/book-call/`. In **Settings → Answer Fern booking**, an administrator can enter separate approved UK and EU calendar URLs. Once entered, the page embeds the provider's live booking calendar. Until then, visitors can choose a preferred weekday and time; WordPress saves the request under **Call requests** and emails `info@ictlondon.co.uk`. The form uses a WordPress nonce, honeypot and hourly IP-based rate limit. It confirms receipt of a request, not a scheduled booking. Configure reliable outgoing mail or SMTP and test delivery on the production host.

The same settings page accepts a Cloudflare Turnstile site key and secret key. Once both are present, the call request form shows the widget and verifies its token with Cloudflare on the server before saving the request. The local Compose file enables Cloudflare's public test keys only for `127.0.0.1` and `localhost`; they are not stored in the WordPress database. Enter real production keys in WordPress or set the `ANSWERFERN_TURNSTILE_SITE_KEY` and `ANSWERFERN_TURNSTILE_SECRET_KEY` environment variables on the host; do not put the secret in GitHub. The request form remains available with its basic spam controls until real keys are configured.

The root `/` route uses Cloudflare's `CF-IPCountry` header to send EU visitors to `/eu/` and others to `/uk/`. Direct regional URLs remain available for search engines and review. To test without changing your IP location, use `/?region=eu` or `/?region=uk`; changing a laptop's language or region setting does not change the IP country reported by Cloudflare.

The public navigation's **Sign in** opens `https://app.answerfern.com/`. The app subdomain and its service must be provisioned separately. WordPress editors use the host's private `/wp-admin/` login, and legacy `/uk/sign-in/` and `/eu/sign-in/` URLs redirect to the app.

Headings, copy, pictures and buttons are editable as Elementor widgets; the header and footer are Elementor templates. The recorded player and workflow are Elementor HTML widgets, so their wording and markup are editable inside WordPress but require using the HTML panel. The favicon, motion styling, and underlying form behavior are theme files and require a theme update rather than a visual Elementor edit.

The existing Cloudflare Pages project serves the static version. WordPress requires a PHP origin. Cloudflare can proxy that origin once the domain and hosting are configured. Test regional routing, editor access and the call-booking integration on the production hostname before switching DNS.

For a stakeholder review, install this theme and import into a **staging WordPress site** on the chosen host, then restrict access to invited reviewers and disable indexing there. The `127.0.0.1` previews only work on this computer. Cloudflare Pages cannot run this WordPress/PHP build. Keep the public domain pointed at the approved existing site until the staging review, mail test, Turnstile production keys and legal approval are complete.

Review the imported policy text, pricing and product claims before publication; some inherited legal pages still contain India-specific company and jurisdiction wording. Use the files in `legal-drafts/` as review material, then replace the WordPress legal pages with approved copy before switching the public domain.
