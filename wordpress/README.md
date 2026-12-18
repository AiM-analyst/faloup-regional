# Answer Fern WordPress

The local installation runs WordPress, Elementor and MariaDB in Docker. The UK and EU pages share a responsive theme and have independently editable content. Header and footer designs are saved as Elementor templates under Templates. Page content is edited under Pages → Edit with Elementor. The hero image, headings, copy and actions are separate widgets. The illustrative conversation and workflow panels are Elementor HTML widgets, so their text and markup can be edited in the visual builder's HTML panel.

## Local setup

From the repository root, build the static source with `python build.py` in the project virtual environment, then run `python wordpress/export.py` to regenerate the import data. Start the containers with `docker compose -p answerfern-wp -f wordpress/compose.yml up -d`.

For a fresh installation run the following commands using the same Compose prefix and `run --rm cli` for each command.

1. `wp core install --url=http://127.0.0.1:8765 --title="Answer Fern" --admin_user=fernadmin --admin_password=YOUR_LOCAL_PASSWORD --admin_email=info@ictlondon.co.uk --skip-email`
2. `wp plugin install elementor --activate`
3. `wp theme activate answerfern`
4. `wp rewrite structure '/%postname%/'`
5. `wp eval-file /seed.php`

The importer upgrades pages and templates created by earlier seed versions through version 5 once. It preserves subsequent Elementor edits. The class migration is only needed for installations created with the initial import.

## Production

Use PHP and MariaDB capable WordPress hosting. Install Elementor, copy the theme and its assets, and run the seed script with WP-CLI after adjusting its content file location to the uploaded `content.json`. Alternatively migrate the local WordPress database and theme using a WordPress migration tool that updates URLs and serialized data. Set the production home and site URLs, use unique credentials, enable HTTPS and configure backups.

The existing Cloudflare Pages project serves the static version. WordPress requires a PHP origin. Cloudflare can proxy that origin once the domain and hosting are configured. Test regional routing, editor access and the demo booking integration on the production hostname before switching DNS.

The local booking button currently opens an email to info@ictlondon.co.uk. Connect an approved booking service before describing it as a calendar. The local sign-in link opens WordPress login for editors. Review the imported policy text, pricing and product claims before publication; some inherited legal pages still contain India-specific company and jurisdiction wording and must be approved for UK and EU use.
