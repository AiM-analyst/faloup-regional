# Answer Fern UK and EU refinement

## Delivery

The existing WordPress and Elementor implementation now uses shared components with regional copy. The UK and EU review sites are available at

- https://answerfern-review.faloup-regional.pages.dev/uk/
- https://answerfern-review.faloup-regional.pages.dev/eu/

The Cloudflare deployment is a static, non-indexable review snapshot. Booking submission and WordPress editing require the WordPress installation. The local WordPress site is at http://127.0.0.1:8765/uk/ and its editor is at http://127.0.0.1:8765/wp-admin/.

## Files changed

- `theme/refinement.php` contains regional copy, scenario data, interactive shortcodes, industry records, approved recording settings, pricing settings and footer.
- `theme/site.js` handles interaction states, chart selection, calculator, region switching and booking steps.
- `theme/style.css` adds responsive layouts, visual flows and component styling.
- `theme/booking.php` adds the request form, regional time zones and stored request details.
- `theme/functions.php` loads the new components and versions assets.
- `seed-refinement.php`, `seed.php` and `compose.yml` install the updated Elementor pages and templates.
- `theme/industry-images/` contains six generated illustrative industry photographs.
- `export-review.py`, `package.py` and the installable ZIPs in `build/` support review and installation.
- `tests/smoke.py` exercises the local site.

## Pages and copy

Both regions include the homepage, Features and seven feature detail pages, Try Fern, Pricing, Industries and all 16 industry pages, Guides and three new guides, Integrations, Company, Trust and data handling, and the demo request page. Existing legal review pages remain pending approval. The homepage uses the supplied scenario headlines and regional wording. Examples use fictional businesses and customers. Industry booking links preserve the selected industry.

## Components

The homepage includes the incoming-call flow, appointment alternatives and acceptance, editable greeting and hours, enquiry filtering, handover states, structured records, a seven-day stacked chart, language examples with translations, integration examples, industry photography, pricing and trust sections, guides and contextual calls to action. The pricing calculator rounds calls individually and separates usage, subscription, credit, telephony, transfers and numbers. Estimates exclude tax.

Regional switching preserves the equivalent published page. The header remains sticky. SEO titles and descriptions are set for key pages and individual industries, with regional alternate links on WordPress. The review export intentionally disables indexing. Check production canonicals, sitemap and robots settings on the final domain before launch.

## Verification

Local Chromium checks passed for both regions, appointment acceptance, all handover and record choices, language and integration selection, enquiry filtering, editable hours, daily and weekly analytics, pricing inputs, industry search, guided practice and region switching. Mobile, tablet and 1024-pixel navigation passed without horizontal overflow at the tested widths. Local booking requests for both regions reached the received state with mail and Turnstile verification mocked. The test hook was removed afterwards. The deployed preview was checked for HTTP 200, regional switching, appointment acceptance, chart selection and industry images.

## Approvals and production blockers

- Commercial rates, billing intervals, credit eligibility, telephony, transfers, number fees and tax treatment require approval. Enter approved rates under Settings → Answer Fern pricing. The site displays rates awaiting confirmation when unset. Estimates exclude tax.
- Verify calling, transfer, language, recording, integration, workspace and access capabilities before presenting examples as live functionality. No named integration partnerships or security certifications are asserted.
- Provide approved regional audio and verified transcript timestamps under Settings → Answer Fern recordings. No unverified recording or invented timestamps are published.
- Live voice trial is unavailable until a verified service is connected. Guided examples are available.
- Configure the regional calendar URLs, production Turnstile keys, mail delivery and request ownership. Without a calendar integration the form records a preferred time, which remains unconfirmed.
- Approve the contracting entity, company details, UK and EU privacy, terms, cookies, processing and subprocessor documentation. Existing legal pages are review notices. Verify retention and access arrangements and provide approved security contact details.
- Arrange WordPress hosting and install the theme and Elementor, then run the import. Take a database backup first. Seed version upgrades can replace Elementor content on existing pages. Review changes before running against an edited production site.
- Configure the production domain, canonical URLs, search indexing and analytics. The review preview is intentionally excluded from search indexing.
