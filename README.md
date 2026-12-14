# Faloup regional frontend

[Abdullah IyandaOlohun Musa](https://github.com/AiM-analyst) contributed to the UK and EU website frontend, localisation and SEO. Faloup’s brand and original materials belong to their respective owners.

A static rebuild of Faloup’s public site using its existing brand and presentation assets. The UK and EU versions use regional English copy and fixed interim equivalents in GBP and EUR. Update the source rates or exchange-rate snapshot in `pricing.py` when local prices are set. UK is the fallback market when a supported EU country is not detected and there is no saved preference.

## Develop

Use Python 3.9 or newer.

```sh
python3 -m venv .venv
.venv/bin/python -m pip install -r requirements.txt
.venv/bin/python build.py
.venv/bin/python check.py
.venv/bin/python -m http.server 8197 -d dist
```

The static preview exposes /uk/ and /eu/ directly. On Cloudflare, unprefixed pages and former India URLs redirect to the selected market. A saved choice takes priority over the Cloudflare country signal. The visible UK and EU links switch to the counterpart page and save the market through the edge, including with JavaScript disabled. Policy links resolve within the active market. Booking and microphone-based voice trials link to Faloup’s live flow. Guided practice and recorded examples run locally in the browser.

## Deploy to Cloudflare Pages

The Cloudflare project uses direct uploads. After building and checking the frontend, run `python3 package_pages.py /path/to/faloup-pages.zip`, then upload the ZIP to the Pages project. The ZIP includes the edge code for region detection.

For a separate Git-connected Pages project, use production branch `main`, no framework preset, repository root, and output directory `dist`. Build with `python3 -m pip install -r requirements.txt && python3 build.py && python3 check.py`.

The default Pages build sets `noindex` while the existing Faloup site is live. When this build becomes the canonical production site, set `SITE_ORIGIN` to its HTTPS origin and `INDEX_SITE=1`. Rebuild and verify the new sitemap, alternate tags and canonicals before submitting the sitemap. If the production host will be `faloup.com`, update the booking and voice links in `build.py` to point to their live service or restore their integration before moving that hostname. The current booking and live voice hand-offs depend on Faloup’s existing site.

The geography mapping is in `market.mjs`, the interim conversion is in `pricing.py`, and the regional pricing presentation is in `build.py`. Original public HTML snapshots and self-hosted assets are in `source/`. The shared guides live in `source/articles.json`.

## Search and content

The build applies the [claude-seo international SEO guidance](https://github.com/AgriciDaniel/claude-seo/tree/main/skills/seo-hreflang) for reciprocal hreflang, exact canonical URLs and a fallback version. The [claude-blog on-page checklist](https://github.com/AgriciDaniel/claude-blog/tree/main/skills/blog-seo-check) informed the guides’ answer-first summaries, descriptive links, sources and Article metadata. `check.py` checks the generated documents, their route relationships, the sitemap and internal links and assets.

## Regional demo recordings

The UK example uses Sophie and Oliver. The EU example uses Amélie and Luca. Generate the corresponding audio and seek points with ElevenLabs Text to Dialogue using two licensed voice IDs for the market.

```sh
python3 generate_demo_audio.py uk --agent AGENT_VOICE_ID --caller CALLER_VOICE_ID
python3 generate_demo_audio.py eu --agent AGENT_VOICE_ID --caller CALLER_VOICE_ID
```

Set `ELEVENLABS_API_KEY` in the environment or the ignored local `.env` file. Rebuild and package after generation. The browser serves the generated recordings as static assets. A regional page displays its transcript if its matching recording is unavailable.
