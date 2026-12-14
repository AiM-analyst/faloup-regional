from hashlib import sha256
import json
import os
import re
import shutil
from html import escape
from pathlib import Path
from urllib.parse import urlsplit, urlunsplit
from xml.sax.saxutils import escape as xml_escape

from bs4 import BeautifulSoup
from cms.prepare import prepare

from demo_audio import localise_sample
from pricing import MARKET_CURRENCY, SOURCE_DATE, SOURCE_URL, amount, rate_per_pulse

ROOT = Path(__file__).resolve().parent
SOURCE = ROOT / "source"
DIST = ROOT / "dist"
ORIGIN = os.getenv("SITE_ORIGIN", "https://faloup-regional.pages.dev").rstrip("/")
INDEX_SITE = os.getenv("INDEX_SITE", "0") == "1"
MARKETS = json.loads((ROOT / "market.json").read_text())
DEFAULT_MARKET = "uk"
ARTICLES = json.loads((SOURCE / "articles.json").read_text())
NEW_ARTICLES = json.loads((SOURCE / "regional-articles.json").read_text())
LEGAL = {"/privacy", "/terms", "/cookies", "/refunds", "/telecom-compliance", "/delivery"}
LIVE = "https://faloup.com"
UI_ASSETS = {
    name: f"/assets/{name}?v=" + sha256((SOURCE / "public" / "assets" / name).read_bytes()).hexdigest()[:12]
    for name in ("market.css", "market-ui.js")
}


def parse(html):
    return BeautifulSoup(html, "html.parser")


def path_for(path, region):
    if path == "/404":
        return "/404.html"
    return f"/{region}" + ("/" if path == "/" else path + "/")


def anchor(label, path, css="action"):
    return f'<a class="{css}" href="{escape(path, quote=True)}">{escape(label)}</a>'


def render_block(title, lead, content="", heading="h1"):
    return (f'<section class="market-block"><div class="wrap">'
            f'<{heading} class="market-large">{escape(title)}</{heading}>'
            f'<p class="market-intro">{escape(lead)}</p>{content}</div></section>')


def pricing(region):
    market = MARKETS[region]
    currency = MARKET_CURRENCY[region][0]
    title = f"AI voice agent pricing for {market['name']}"
    lead = f"Compare Pay as you go and Starter in {currency}. These interim prices are converted from Faloup’s published base rates."
    def price(rate, *, unit_rate=False):
        return escape(amount(region, rate, unit_rate=unit_rate))

    content = f"""
        <div class="market-choices market-plans">
          <section><h2>Pay as you go</h2><p class="market-plan-price">{price("payg", unit_rate=True)} <small>per 30 seconds</small></p>
            <p>No monthly fee. Pay for connected calls.</p>{anchor("Book a demo", "/book-demo/?plan=Pay+as+you+go")}</section>
          <section><h2>Starter</h2><p class="market-plan-price">{price("monthly")} <small>per month</small></p>
            <p>Includes {price("monthly")} in monthly usage credit. AI voice costs {price("starter", unit_rate=True)} per 30 seconds.</p>
            {anchor("Book a Starter demo", "/book-demo/?plan=Starter")}</section>
        </div>
        <h2>Additional charges</h2>
        <dl class="market-rate-list">
          <div><dt>Telephony, per 30 seconds</dt><dd>{price("telephony", unit_rate=True)}</dd></div>
          <div><dt>Call transfer, per 30 seconds</dt><dd>{price("telephony", unit_rate=True)}</dd></div>
          <div><dt>Phone number, per month</dt><dd>{price("number")}</dd></div>
        </dl>
        <p class="market-note">Prices exclude any applicable taxes. Estimates convert the full charge before rounding to the nearest penny or cent.</p>
        <section class="market-calculator" data-currency="{currency}" data-locale="{market['lang']}"
          data-payg-rate="{rate_per_pulse(region, 'payg')}" data-starter-rate="{rate_per_pulse(region, 'starter')}">
          <h2>Estimate the AI voice cost of a connected call</h2>
          <label for="regional-call-seconds">Call length in seconds</label>
          <input id="regional-call-seconds" type="number" min="1" max="600" step="1" inputmode="numeric" value="20">
          <dl class="market-rate-list" aria-live="polite">
            <div><dt>Pay as you go</dt><dd data-estimate="payg">{price("payg")}</dd></div>
            <div><dt>Starter</dt><dd data-estimate="starter">{price("starter")}</dd></div>
          </dl>
          <p>Faloup rounds up each connected call to the next 30 seconds.</p>
        </section>
        <p class="market-note">Exchange rates from the {anchor("European Central Bank", SOURCE_URL, "market-source")} on {SOURCE_DATE}. The conversion is fixed until Faloup updates local pricing.</p>
    """
    return render_block(title, lead, content), title, lead


def market_intro(path, region):
    if region not in {"uk", "eu"}:
        return ""
    uk = region == "uk"
    if path == "/":
        return ("For UK teams taking enquiries, booking appointments and routing callers to the right colleague."
                if uk else "For EU teams that handle calls across markets, languages and working hours.")
    if path == "/try-faloup":
        return ("Try how Faloup handles an appointment enquiry or passes a call to your UK team."
                if uk else "Try a call workflow, then choose the languages and hand-off rules your team needs to test.")
    if path == "/industry":
        return ("Find an example for your UK business, from appointment bookings to service enquiries."
                if uk else "Find an example for your sector and think through which languages and teams handle each call.")
    if path.startswith("/industry/"):
        return ("For UK teams, map your opening hours, call enquiries and fallback numbers before the demo."
                if uk else "For EU teams, map the countries you serve, the languages callers expect and which team takes transferred calls.")
    return ""


def articles_for(region):
    legacy = {
        slug: {**article, "title": f"{article['title']} ({MARKETS[region]['label']})"}
        for slug, article in ARTICLES.items()
    }
    if region == "uk":
        legacy["eu-multilingual-call-handoffs"].update(
            title="Planning multilingual call hand-offs for UK teams",
            summary="Match callers to the right support language and set a UK-time callback window when a transfer is unavailable.",
            sections=[
                ["Ask how the caller wants to continue", "Give callers a clear way to request a language or ask for a person. Work with your support team to list the languages available in each shift, including weekends and bank holidays."],
                ["Pass the next step to the right colleague", "Tell the receiving adviser the preferred language, reason for calling and any callback window already agreed. Use UK local time when offering a callback from the UK team."],
                ["Test before forwarding your main number", "Try a mid-call language change, a busy queue and a caller who declines a callback. Have the receiving team confirm it can use the hand-off summary without asking the caller to start again."],
            ],
            sources=[["Faloup’s guided call examples", "/try-faloup/"]],
        )
    else:
        legacy["uk-business-phone-routing"].update(
            title="How to route incoming business calls across EU markets",
            summary="Map your regional business lines, local support hours and the moment each caller should reach a colleague.",
            sections=[
                ["List the inbound number for each market", "Record which local number callers dial, the current destination, who can change it and the languages the receiving team covers. Ask your telecoms provider whether each line can forward or move to a new service."],
                ["Route calls to a team with the right coverage", "Decide where new enquiries, service requests and urgent calls land. Set the receiving team’s time zone and confirm what a caller hears when the office is closed."],
                ["Try the transfer with the receiving team", "Place a test call from outside the company. Explain a fictional support issue, ask for a person and repeat the test when the target is busy. Verify that the message reaches the intended team with the caller’s preferred language and local callback window."],
            ],
            sources=[["Faloup’s guided call examples", "/try-faloup/"]],
        )
    return {**legacy, **{slug: variants[region] for slug, variants in NEW_ARTICLES.items()}}


def guide_index(region):
    content = '<div class="market-choices">'
    for slug, article in articles_for(region).items():
        content += (f'<article><h2>{anchor(article["title"], "/guides/" + slug + "/", "market-article-link")}</h2>'
                    f'<p>{escape(article["summary"])}</p></article>')
    return render_block("Guides for business calls", "Work through call routing, pricing and hand-offs before a demo.", content + "</div>")


def guide_article(slug, region):
    article = articles_for(region)[slug]
    published = ' · <time datetime="2026-12-14">14 December 2026</time>' if slug in NEW_ARTICLES else ''
    content = f'<div class="market-read"><p class="market-note">Faloup editorial team{published}</p>'
    for heading, paragraph in article["sections"]:
        content += f"<h2>{escape(heading)}</h2><p>{escape(paragraph)}</p>"
    content += "<h2>References</h2><ul>"
    content += "".join(f"<li>{anchor(title, href, 'market-article-link')}</li>" for title, href in article["sources"])
    content += "</ul>" + anchor("See pricing for your market", "/pricing/") + " " + anchor("Explore call workflows", "/industry/") + "</div>"
    return render_block(article["title"], article["summary"], content)


def region_switcher(path, region):
    destination = "/" if path == "/404" else path
    controls = []
    for key, market in MARKETS.items():
        label = escape(market["label"])
        if key == region:
            controls.append(f'<span aria-current="true">{label}</span>')
        else:
            href = path_for(destination, key) + "?market=" + key
            controls.append(f'<a href="{href}" data-market-link="{key}">{label}</a>')
    return '<div class="market-switcher" role="group" aria-label="Region">' + "".join(controls) + "</div>"


def apply_metadata(doc, path, region, title, description):
    canonical = ORIGIN + path_for(path, region)
    href = lambda name: doc.new_tag("link", attrs={"rel": name})
    for tag in doc.head.select('script, link[rel="canonical"], link[rel="alternate"], meta[name="google-site-verification"]'):
        tag.decompose()
    doc.html["lang"] = MARKETS[region]["lang"]
    doc.title.string = title
    for query, value in {
        'meta[name="description"]': description,
        'meta[property="og:title"]': title,
        'meta[property="og:description"]': description,
        'meta[property="og:url"]': canonical,
        'meta[property="og:image"]': ORIGIN + "/social-card.png",
        'meta[name="twitter:title"]': title,
        'meta[name="twitter:description"]': description,
        'meta[name="twitter:image"]': ORIGIN + "/social-card.png",
        'meta[name="robots"]': "index, follow, max-image-preview:large" if INDEX_SITE and path != "/404" else "noindex, follow",
    }.items():
        doc.select_one(query)["content"] = value
    tag = href("canonical")
    tag["href"] = canonical
    doc.head.append(tag)
    if path != "/404":
        alternates = [(market["hreflang"], key) for key, market in MARKETS.items()]
        alternates.append(("x-default", DEFAULT_MARKET))
        for language, key in alternates:
            tag = href("alternate")
            tag["hreflang"] = language
            tag["href"] = ORIGIN + path_for(path, key)
            doc.head.append(tag)
    graph = [
        {"@type": "Organization", "@id": ORIGIN + "/#organization", "name": "Faloup", "url": ORIGIN + "/"},
        {"@type": "WebPage", "@id": canonical + "#webpage", "url": canonical, "name": title,
         "description": description, "inLanguage": MARKETS[region]["lang"]},
    ]
    if path.startswith("/guides/"):
        og_type = doc.select_one('meta[property="og:type"]')
        if og_type is None:
            og_type = doc.new_tag("meta", attrs={"property": "og:type"})
            doc.head.append(og_type)
        og_type["content"] = "article"
        graph.append({"@type": "BlogPosting", "headline": title.removesuffix(" | Faloup"), "description": description,
                      "mainEntityOfPage": canonical, "image": ORIGIN + "/social-card.png",
                      "inLanguage": MARKETS[region]["lang"],
                      "author": {"@type": "Organization", "name": "Faloup editorial team"},
                      "publisher": {"@id": ORIGIN + "/#organization"}})
        if path.rsplit("/", 1)[-1] in NEW_ARTICLES:
            graph[-1]["datePublished"] = "2026-12-14"
    if path not in {"/", "/404"}:
        crumbs = [{"name": "Home", "item": ORIGIN + path_for("/", region)}]
        if path.startswith("/industry/") or path.startswith("/guides/"):
            parent = "/" + path.split("/")[1]
            crumbs.append({"name": parent[1:].title(), "item": ORIGIN + path_for(parent, region)})
        crumbs.append({"name": title.removesuffix(" | Faloup"), "item": canonical})
        graph.append({"@type": "BreadcrumbList", "itemListElement": [
            {"@type": "ListItem", "position": index, **crumb} for index, crumb in enumerate(crumbs, 1)]})
    if path != "/404":
        schema = doc.new_tag("script", type="application/ld+json")
        schema.string = json.dumps({"@context": "https://schema.org", "@graph": graph}).replace("<", "\\u003c")
        doc.head.append(schema)


def build_page(raw, path, region, valid):
    doc = parse(raw)
    main = doc.select_one("main")
    title = doc.title.get_text()
    description = doc.select_one('meta[name="description"]')["content"]
    market = MARKETS[region]
    intro = market_intro(path, region)

    if path == "/pricing":
        markup, title, description = pricing(region)
        title += " | Faloup"
        main.clear()
        main.append(parse(markup))
    elif path == "/guides":
        title = f"AI voice agent guides for {market['label']} businesses | Faloup"
        description = ("Read how to plan inbound calls, test a transfer and compare voice agent costs in pounds."
                       if region == "uk" else "Read how to plan multilingual calls, route enquiries by market and compare costs in euros.")
        main.clear()
        main.append(parse(guide_index(region)))
    elif path.startswith("/guides/"):
        slug = path.rsplit("/", 1)[-1]
        article = articles_for(region)[slug]
        title = article["title"] + " | Faloup"
        description = article["summary"]
        main.clear()
        main.append(parse(guide_article(slug, region)))
    elif path == "/404":
        title = "Page not found | Faloup"
        description = "Find your way back to Faloup."
        main.clear()
        main.append(parse(render_block("Page not found", "Check the address or return to the Faloup homepage.", anchor("Go to Faloup", "/"))))
    elif path == "/book-demo":
        title = f"Book an AI Voice Agent Demo for {market['label']} Teams | Faloup"
        description = ("See how Faloup handles calls, appointment enquiries and transfers for your UK team."
                       if region == "uk" else "See how Faloup handles calls and routes enquiries across your EU markets and support languages.")
        form = main.select_one(".booking-details")
        if form:
            handoff = (f'<div class="market-handoff"><h2>Choose a demo time</h2>'
                       f'<p>{"Tell us how your UK team handles calls." if region == "uk" else "Tell us which countries and languages you serve." if region == "eu" else "Tell us which calls your team handles."} Continue to Faloup’s booking calendar to select a time.</p>'
                       f'<p>{anchor("Open booking calendar", LIVE + "/book-demo", "action hosted-booking")}</p>'
                       "</div>")
            form.replace_with(parse(handoff))
        for element in main.select('.booking-progress, .booking-steps, .booking-step, .booking-calendar, .booking-summary, .booking-content > h2'):
            element.decompose()
    elif path == "/try-faloup":
        voice = next((button for button in main.select("button") if button.get_text(strip=True) == "Voice call"), None)
        if voice:
            voice.replace_with(parse(anchor("Try a live voice call", LIVE + "/try-faloup", "market-live-trial")))
        for note in main.select(".trial-availability-note"):
            note.decompose()
    elif path == "/":
        cost = main.select_one("#pricing")
        if cost:
            heading = "Pricing for " + market["name"]
            content = anchor("See pricing", "/pricing/")
            lead = f"Pay as you go from {amount(region, 'payg', unit_rate=True)} per 30 seconds, or choose Starter at {amount(region, 'monthly')} per month."
            cost.replace_with(parse(render_block(heading, lead, content, "h2").replace(
                '<section class="market-block">', '<section class="market-block" id="pricing">', 1)))

    if path == "/":
        echo = main.select_one(".call-echo")
        if echo:
            echo.decompose()
        inline_price = main.select_one(".call-intro-actions a.call-mobile-pricing")
        detached_price = main.select_one(".call-hero a.call-price-link")
        if inline_price and detached_price:
            detached_price.decompose()
            inline_price["class"] = ["call-hero-pricing"]
        hero_heading = main.select_one(".call-intro h2")
        mast = main.select_one(".call-mast")
        if mast:
            mast.clear()
            mast.append(parse('Make every <span>call count.</span>'))
        if hero_heading:
            hero_heading.clear()
            hero_heading.append("AI voice agents for business calls")

    if intro:
        lead = main.select_one("h1")
        if lead:
            if path == "/":
                lead = main.select_one(".call-hero h2") or lead
            lead.insert_after(parse(f'<p class="market-intro">{escape(intro)}</p>'))
        title = title.removesuffix(" | Faloup") + f" ({market['label']}) | Faloup"
        description = "Faloup AI voice agents. " + intro

    main["tabindex"] = "-1"
    if region in {"uk", "eu"} and path not in LEGAL and not path.startswith("/guides"):
        for node in main.find_all(string=True):
            if node.parent.name in {"script", "style"} or node.find_parent(["svg", "option"]):
                continue
            substitutions = {"inquiries": "enquiries", "inquiry": "enquiry", "organize": "organise",
                             "customize": "customise", "license plate": "registration number", "zip code": "postcode",
                             "ZIP code": "Postcode", "cell phone": "mobile phone", "schedule a demo": "book a demo"}
            updated = re.sub(r"\b(" + "|".join(substitutions) + r")\b", lambda m: substitutions[m.group()], str(node))
            if updated != str(node):
                node.replace_with(updated)

    localise_sample(main, region, path)

    header = doc.select_one("header")
    navigation = header.select_one("#main-navigation")
    # Preserve the original navigation order and append guides next to industry pages.
    industry = navigation.find("a", href="/industry")
    if industry:
        industry.insert_after(parse(anchor("Guides", "/guides/", "market-nav-guides")))
    else:
        navigation.append(parse(anchor("Guides", "/guides/", "market-nav-guides")))

    for link in doc.select("a[href]"):
        parts = urlsplit(link["href"])
        link_path = parts.path.rstrip("/") or "/"
        source_path = "/pricing" if link_path == "/in/pricing" else link_path
        if not parts.scheme and not parts.netloc and parts.path.startswith("/") and source_path in valid:
            link["href"] = urlunsplit(("", "", path_for(source_path, region), parts.query, parts.fragment))
            if source_path == path and navigation in link.parents:
                link["aria-current"] = "page"
            elif navigation in link.parents:
                link.attrs.pop("aria-current", None)
    button = header.select_one(".menu-toggle")
    if button:
        button.wrap(doc.new_tag("div", attrs={"class": "market-tools"}))
    footer = doc.select_one("footer")
    if footer:
        footer.append(parse(f'<div class="footer-region">{region_switcher(path, region)}</div>'))
    for script in doc.body.select("script"):
        script.decompose()
    for tag in doc.select('link[rel="modulepreload"], link[rel="preload"][as="script"]'):
        tag.decompose()
    doc.body["data-market"] = region
    apply_metadata(doc, path, region, title, description)
    doc.head.append(parse(
        f'<link rel="stylesheet" href="{UI_ASSETS["market.css"]}">'
        f'<script src="{UI_ASSETS["market-ui.js"]}" defer></script>'
    ))
    return "<!doctype html>\n" + str(doc.html)


def run():
    if urlsplit(ORIGIN).scheme != "https" or not urlsplit(ORIGIN).netloc or urlsplit(ORIGIN).path:
        raise SystemExit("SITE_ORIGIN must be an HTTPS origin without a path")
    if DIST.exists():
        shutil.rmtree(DIST)
    shutil.copytree(SOURCE / "public", DIST)
    pages = {"/" if f.stem == "home" else "/" + f.stem.replace("--", "/"): f.read_text()
             for f in (SOURCE / "pages").glob("*.html")}
    pages["/pricing"] = pages.pop("/in/pricing")
    pages["/guides"] = pages["/industry"]
    pages.update({"/guides/" + slug: pages["/industry"] for slug in articles_for(DEFAULT_MARKET)})
    pathnames = sorted(pages)
    (ROOT / "regional-paths.json").write_text(json.dumps(pathnames, indent=2) + "\n")
    route_paths = ["/" if path == "/" else path + suffix for path in pathnames for suffix in ("", "/")]
    route_paths.extend(["/uk/*", "/eu/*", "/in/*", "/uk", "/eu", "/in"])
    (DIST / "_routes.json").write_text(json.dumps({"version": 1, "include": route_paths, "exclude": []}) + "\n")
    urls = []
    for path, raw in pages.items():
        for region in MARKETS:
            public_path = path_for(path, region)
            file = DIST / public_path.lstrip("/") / "index.html"
            file.parent.mkdir(parents=True, exist_ok=True)
            file.write_text(build_page(raw, path, region, pages))
            urls.append(ORIGIN + public_path)
    (DIST / "404.html").write_text(build_page(pages["/"], "/404", DEFAULT_MARKET, pages))
    (DIST / "index.html").write_text(
        '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Faloup</title>'
        '<meta name="robots" content="noindex, follow"><meta http-equiv="refresh" content="0; url=/uk/"></head>'
        '<body><p>Visit Faloup for <a href="/uk/">the UK</a> or <a href="/eu/">the EU</a>.</p></body></html>'
    )
    url_tags = "".join(f"  <url><loc>{xml_escape(url)}</loc></url>\n" for url in sorted(urls))
    (DIST / "sitemap.xml").write_text('<?xml version="1.0" encoding="UTF-8"?>\n'
                                     '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n'
                                     + url_tags + "</urlset>\n")
    (DIST / "robots.txt").write_text(f"User-agent: *\nAllow: /\nSitemap: {ORIGIN}/sitemap.xml\n")
    prepare(DIST, "Faloup", "guides")
    print(f"Generated {len(urls)} pages and a shared 404 page")


if __name__ == "__main__":
    run()
