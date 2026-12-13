import json
import os
import re
import shutil
from html import escape
from pathlib import Path
from urllib.parse import urlsplit, urlunsplit
from xml.sax.saxutils import escape as xml_escape

from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parent
SOURCE = ROOT / "source"
DIST = ROOT / "dist"
ORIGIN = os.getenv("SITE_ORIGIN", "https://faloup-regional.pages.dev").rstrip("/")
INDEX_SITE = os.getenv("INDEX_SITE", "0") == "1"
MARKETS = json.loads((ROOT / "market.json").read_text())
ARTICLES = json.loads((SOURCE / "articles.json").read_text())
LEGAL = {"/privacy", "/terms", "/cookies", "/refunds", "/telecom-compliance", "/delivery"}
LIVE = "https://faloup.com"


def parse(html):
    return BeautifulSoup(html, "html.parser")


def path_for(path, region):
    prefix = "" if region == "global" or path in LEGAL else f"/{region}"
    return prefix + ("/" if path == "/" else path + "/")


def anchor(label, path, css="action"):
    return f'<a class="{css}" href="{escape(path, quote=True)}">{escape(label)}</a>'


def render_block(title, lead, content="", heading="h1"):
    return (f'<section class="market-block"><div class="wrap">'
            f'<{heading} class="market-large">{escape(title)}</{heading}>'
            f'<p class="market-intro">{escape(lead)}</p>{content}</div></section>')


def quote_label(region):
    return {"uk": "Request a UK quote", "eu": "Request an EU quote"}.get(region, "Request a quote")


def pricing(region):
    market = MARKETS[region]
    label = quote_label(region)
    if region == "uk":
        lead = "Request a quote in GBP for your UK business. Share your expected call volume, UK phone number requirements and any transfers to your team."
    elif region == "eu":
        lead = "Request a quote in EUR. Share the EU countries you serve, the languages your callers use and where your phone numbers are based."
    else:
        lead = "Choose your market for local pricing. Faloup publishes INR rates for India and prepares quotes in GBP for the UK and EUR for the EU."
    content = anchor(label, "/book-demo/?intent=quote")
    if region == "global":
        content = ('<div class="market-choices">' + "".join(
            f'<section><h2>{escape(m["label"])}</h2>{anchor("See " + m["label"] + " pricing", path_for("/pricing", key))}</section>'
            for key, m in MARKETS.items() if key != "global") + "</div>")
    else:
        content += (
            '<div class="market-choices">'
            '<section><h2>Call handling</h2><p>Share how many inbound and outbound calls you expect and how long they usually last.</p></section>'
            f'<section><h2>Numbers and transfers</h2><p>{"Tell us which UK number you use and where callers should be transferred." if region == "uk" else "List the countries, phone numbers and fallback teams we should cover."}</p></section>'
            '<section><h2>Your quote</h2><p>Ask for an itemised estimate for usage, telephony and any applicable taxes. A recent bill is a useful starting point.</p></section></div>'
            '<h2>Pricing questions</h2>'
            '<details><summary>Can I share a recent bill?</summary><p>Yes. Bring an estimate of your connected calls, typical call lengths and transfer volume. You can leave out caller names and numbers.</p></details>'
            '<details><summary>What if I serve more than one country?</summary><p>Share the countries you cover and the lines you want to use so we can scope your quote.</p></details>'
        )
    title = f"AI voice agent pricing for {market['name']}"
    if region == "global":
        title = "AI voice agent pricing by region"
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


def guide_index():
    content = '<div class="market-choices">'
    for slug, article in ARTICLES.items():
        content += (f'<article><h2>{anchor(article["title"], "/guides/" + slug + "/", "market-article-link")}</h2>'
                    f'<p>{escape(article["summary"])}</p></article>')
    return render_block("Guides for business calls", "Work through call routing, pricing and hand-offs before a demo.", content + "</div>")


def guide_article(slug):
    article = ARTICLES[slug]
    content = '<div class="market-read"><p class="market-note">Faloup editorial team</p>'
    for heading, paragraph in article["sections"]:
        content += f"<h2>{escape(heading)}</h2><p>{escape(paragraph)}</p>"
    content += "<h2>References</h2><ul>"
    content += "".join(f"<li>{anchor(title, href, 'market-article-link')}</li>" for title, href in article["sources"])
    content += "</ul>" + anchor("See pricing for your market", "/pricing/") + " " + anchor("Explore call workflows", "/industry/") + "</div>"
    return render_block(article["title"], article["summary"], content)


def region_menu(path, region):
    destination = "/" if path in LEGAL or path == "/404" else path
    options = []
    for key, market in MARKETS.items():
        href = path_for(destination, key)
        if key == "global":
            href += "?market=global"
        current = ' aria-current="true"' if key == region else ""
        options.append(f'<li><a href="{href}" data-market="{key}"{current}>{escape(market["label"])}</a></li>')
    return (f'<details class="market-menu"><summary aria-label="Region, {MARKETS[region]["label"]}">'
            f'{MARKETS[region]["label"]}</summary><ul class="market-list">{"".join(options)}</ul></details>')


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
    if path not in LEGAL and path != "/404":
        for key, market in MARKETS.items():
            tag = href("alternate")
            tag["hreflang"] = market["hreflang"]
            tag["href"] = ORIGIN + path_for(path, key)
            doc.head.append(tag)
    graph = [
        {"@type": "Organization", "@id": ORIGIN + "/#organization", "name": "Faloup", "url": ORIGIN + "/"},
        {"@type": "WebPage", "@id": canonical + "#webpage", "url": canonical, "name": title,
         "description": description, "inLanguage": MARKETS[region]["lang"]},
    ]
    if path.startswith("/guides/"):
        graph.append({"@type": "Article", "headline": title.removesuffix(" | Faloup"), "description": description,
                      "mainEntityOfPage": canonical, "image": ORIGIN + "/social-card.png",
                      "author": {"@id": ORIGIN + "/#organization"}, "publisher": {"@id": ORIGIN + "/#organization"}})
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

    if path == "/pricing" and region != "in":
        markup, title, description = pricing(region)
        title += " | Faloup"
        main.clear()
        main.append(parse(markup))
    elif path == "/guides":
        title = "Guides for business calls | Faloup"
        description = "Work through call routing, voice agent pricing and human hand-offs before a Faloup demo."
        main.clear()
        main.append(parse(guide_index()))
    elif path.startswith("/guides/"):
        slug = path.rsplit("/", 1)[-1]
        title = ARTICLES[slug]["title"] + " | Faloup"
        description = ARTICLES[slug]["summary"]
        main.clear()
        main.append(parse(guide_article(slug)))
    elif path == "/404":
        title = "Page not found | Faloup"
        description = "Find your way back to Faloup."
        main.clear()
        main.append(parse(render_block("Page not found", "Check the address or return to the Faloup homepage.", anchor("Go to Faloup", "/"))))
    elif path == "/book-demo":
        form = main.select_one(".booking-details")
        if form:
            handoff = (f'<div class="market-handoff"><h2 data-booking-title>Choose a demo time</h2>'
                       f'<p data-booking-description>{"Tell us how your UK team handles calls." if region == "uk" else "Tell us which countries and languages you serve." if region == "eu" else "Tell us which calls your team handles."} Continue to Faloup’s booking calendar to select a time.</p>'
                       f'<p>{anchor("Open booking calendar", LIVE + "/book-demo", "action hosted-booking")}</p>'
                       f'<p class="market-note"><a data-quote-email href="mailto:help@faloup.com">Email Faloup about pricing</a></p></div>')
            form.replace_with(parse(handoff))
        for element in main.select('.booking-progress, .booking-steps, .booking-step, .booking-calendar, .booking-summary, .booking-content > h2'):
            element.decompose()
    elif path == "/try-faloup":
        voice = next((button for button in main.select("button") if button.get_text(strip=True) == "Voice call"), None)
        if voice:
            voice.replace_with(parse(anchor("Try a live voice call", LIVE + "/try-faloup", "market-live-trial")))
        for note in main.select(".trial-availability-note"):
            note.decompose()
    elif path == "/" and region != "in":
        cost = main.select_one("#pricing")
        if cost:
            heading = "Get a quote for " + market["name"] if region != "global" else "Find pricing for your market"
            content = anchor(quote_label(region) if region != "global" else "See regional pricing", "/pricing/")
            lead = (f"Tell us your call volume and phone requirements for a quote in {market['currency']}."
                    if market["currency"] else "See published India rates or request a UK or EU quote.")
            cost.replace_with(parse(render_block(heading, lead, content, "h2").replace(
                '<section class="market-block">', '<section class="market-block" id="pricing">', 1)))
        for price_link in main.select('.call-hero a[href="#pricing"]'):
            price_link.clear()
            price_link.append(quote_label(region) if region != "global" else "See regional pricing")

    if intro:
        lead = main.select_one("h1")
        if lead:
            if path == "/":
                lead = main.select_one(".call-hero h2") or lead
            lead.insert_after(parse(f'<p class="market-intro">{escape(intro)}</p>'))
        title = title.removesuffix(" | Faloup") + f" ({market['label']}) | Faloup"
        description = intro + " " + description.split(". ")[0].rstrip(".") + "."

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
        button.insert_before(parse(region_menu(path, region)))
    else:
        header.append(parse(region_menu(path, region)))
    for script in doc.body.select("script"):
        script.decompose()
    for tag in doc.select('link[rel="modulepreload"], link[rel="preload"][as="script"]'):
        tag.decompose()
    doc.body["data-market"] = region
    apply_metadata(doc, path, region, title, description)
    doc.head.append(parse('<link rel="stylesheet" href="/assets/market.css"><script src="/assets/market-ui.js" defer></script>'))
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
    pages.update({"/guides/" + slug: pages["/industry"] for slug in ARTICLES})
    pathnames = sorted(set(pages) - LEGAL)
    (ROOT / "regional-paths.json").write_text(json.dumps(pathnames, indent=2) + "\n")
    route_paths = ["/" if path == "/" else path + suffix for path in pathnames for suffix in ("", "/")]
    (DIST / "_routes.json").write_text(json.dumps({"version": 1, "include": route_paths, "exclude": []}) + "\n")
    urls = []
    for path, raw in pages.items():
        for region in (["global"] if path in LEGAL else MARKETS):
            public_path = path_for(path, region)
            file = DIST / public_path.lstrip("/") / "index.html"
            file.parent.mkdir(parents=True, exist_ok=True)
            file.write_text(build_page(raw, path, region, pages))
            urls.append(ORIGIN + public_path)
    (DIST / "404.html").write_text(build_page(pages["/"], "/404", "global", pages))
    url_tags = "".join(f"  <url><loc>{xml_escape(url)}</loc></url>\n" for url in sorted(urls))
    (DIST / "sitemap.xml").write_text('<?xml version="1.0" encoding="UTF-8"?>\n'
                                     '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n'
                                     + url_tags + "</urlset>\n")
    (DIST / "robots.txt").write_text(f"User-agent: *\nAllow: /\nSitemap: {ORIGIN}/sitemap.xml\n")
    print(f"Generated {len(urls)} pages and a shared 404 page")


if __name__ == "__main__":
    run()
