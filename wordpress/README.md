# Answer Fern WordPress

The UK and EU sites share a responsive Elementor theme and have separate regional pages. The homepage follows a fictional Alder Dental call from preparation through booking, handover, reporting and cost planning. The Features, Integrations, Company, Trust, Phone routing, Guides and 16 industry pages are linked from the regional experience.

## Editing

Use **Pages → Edit with Elementor** to edit section headings, copy, images, links and shortcode widgets. Header and footer templates are under **Templates**. The example data and industry definitions live in `theme/journey.php`, and the interactive behaviour and styles in `theme/site.js` and `theme/style.css`. The script editor runs locally in the visitor's browser and does not place calls or send data.

Use the page editor's **Answer Fern search appearance** fields for SEO titles and descriptions. Create a published child page of the regional Guides page to add a guide. WordPress provides the sitemap and the theme outputs regional alternates and a robots response.

## Install

Upload `build/answerfern-theme.zip` under Appearance → Themes and activate Elementor. Extract `build/answerfern-import.zip` and run `wp eval-file /path/to/answerfern-import/seed.php` with WP-CLI. Keep `seed-journey.php` and `content.json` beside the seed file. The active theme must be installed first. Back up the database before running an upgrade. A newer seed version replaces previously seeded layouts for the affected pages, including any edits to those layouts.

For local development run `docker compose -p answerfern-wp -f wordpress/compose.yml up -d`. Run WP-CLI with `docker compose -p answerfern-wp -f wordpress/compose.yml run --rm cli wp eval-file /seed.php` after WordPress and Elementor are installed. Rebuild bundles with `python3 wordpress/package.py`.

## Launch review

The examples are fictional and the rates are illustrative. Confirm subscription prices, usage units, credits, number and transfer fees, applicable taxes, supported languages, integrations and telephone routing with the service owner. Confirm the legal entity and any relationship with Faloup. The company page identifies ICT London as the product brand and describes Faloup as an editorial reference pending confirmation of any commercial or technical relationship.

The legal pages show review status until approved notices replace them. Review the drafts in `legal-drafts/`. Confirm data processing, recording, retention, suppliers and applicable legal requirements. Configure the production calendar URLs and Cloudflare Turnstile keys under **Settings → Answer Fern booking**, test outgoing email and confirm the customer app at https://app.answerfern.com/. The booking request form stores requests in WordPress and sends an email notification. A request becomes a booking only after confirmation.

Cloudflare Pages review previews are static, use noindex and disable form submission. A PHP and MariaDB WordPress host is needed for the editable production site. Configure HTTPS, backups, access controls and production domain routing before launch.

### Layout update for an existing site

After backing up the database, install the updated theme and voice plugin. Run
`wp eval-file /path/to/answerfern-import/layout-migration.php` to reorganise existing
Elementor sections while preserving their widgets. Clear the Elementor and page
caches afterwards. Fresh installations receive the layout through the seed.
