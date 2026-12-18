# Answer Fern WordPress handover

## What is ready

- The Answer Fern theme, UK and EU page content, Elementor layouts, images and recorded call samples are in this repository.
- The header, footer and page sections can be edited in Elementor. Editors can add regional guides and edit each page's SEO title and description in WordPress.
- The WordPress build includes regional routing, a pricing estimator, a public **Sign in** link to `https://app.answerfern.com/`, and a call request form that saves requests in WordPress. A calendar can be embedded after approved UK and EU booking URLs are entered.
- [UK review site](https://answerfern-review.faloup-regional.pages.dev/uk/) and [EU review site](https://answerfern-review.faloup-regional.pages.dev/eu/) show the design. They are static Cloudflare Pages snapshots with indexing blocked; they cannot run WordPress forms or editor sign-in.

## Put it on a WordPress host

The host needs PHP, MariaDB/MySQL, HTTPS, WordPress, Elementor and WP-CLI. A staging address is useful for testing before pointing `answerfern.com` at the host.

1. Install WordPress and Elementor on the host. Create unique editor accounts and enable HTTPS.
2. Download [answerfern-theme.zip](build/answerfern-theme.zip) and [answerfern-import.zip](build/answerfern-import.zip) from this repository.
3. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, upload the theme ZIP and activate Answer Fern.
4. Extract the import ZIP on the server. Run `wp eval-file /path/to/answerfern-import/seed.php` from the WordPress installation directory. Keep `content.json` beside `seed.php`. This is a WP-CLI seed bundle, not a ZIP for WordPress's built-in importer.
5. Set permalinks to **Post name**. Check `/uk/`, `/eu/`, the navigation, images, audio, pricing and mobile layout. The header and footer are under **Templates**; page content is under **Pages → Edit with Elementor**. The public Sign in link opens `app.answerfern.com`; its DNS and application hosting must be configured separately.
6. Under **Settings → Answer Fern booking**, enter approved UK/EU calendar URLs if available and production Cloudflare Turnstile keys. Configure outgoing email/SMTP and submit a test call request. Without calendar URLs, the form records a *request* for the team to confirm, rather than a confirmed booking.
7. Review and replace UK and EU legal text using `legal-drafts/`, verify pricing and claims, and test the separate app sign-in once its service is available. WordPress editors use the host's private `/wp-admin/` login; the public Sign in link does not open WordPress.
8. When staging is approved, point the domain through Cloudflare to the WordPress host, verify HTTPS and region routing, and enable indexing on the approved live site.

The repository is the source for the theme and initial page import. After installation, day-to-day content, guides and SEO metadata are edited directly in WordPress. A later GitHub change to the theme needs a new theme deployment; rerunning the seed can replace seeded Elementor layouts, so back up the site and review changes first. See [README.md](README.md) for local setup and detailed configuration.
