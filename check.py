from collections import Counter
from pathlib import Path
from urllib.parse import urlsplit
from xml.etree import ElementTree

from bs4 import BeautifulSoup

from build import DIST, INDEX_SITE, ORIGIN, MARKETS

pages = {}
errors = []
for file in DIST.rglob("*.html"):
    if "_cms" in file.relative_to(DIST).parts:
        continue
    path = "/" + file.relative_to(DIST).as_posix().removesuffix("index.html")
    pages[path] = BeautifulSoup(file.read_text(), "html.parser")

for path, doc in pages.items():
    if path == "/":
        continue
    if len(doc.select("h1")) != 1:
        errors.append(f"{path} needs one h1")
    canonicals = doc.select('link[rel="canonical"]')
    if path != "/404.html" and (len(canonicals) != 1 or canonicals[0]["href"] != ORIGIN + path):
        errors.append(f"{path} has an incorrect canonical")
    alts = {tag["hreflang"]: tag["href"] for tag in doc.select('link[rel="alternate"][hreflang]')}
    if path != "/404.html":
        if len(alts) != len(MARKETS) + 1 or ORIGIN + path not in alts.values():
            errors.append(f"{path} lacks self-referencing alternates")
        market = path.split("/")[1]
        if market not in MARKETS or doc.body.get("data-market") != market:
            errors.append(f"{path} is outside the supported markets")
        region_link = doc.select_one("footer .market-switcher a")
        other = next(key for key in MARKETS if key != market)
        if region_link is None or region_link.get("href") != "/" + other + path[len(market) + 1:] + "?market=" + other:
            errors.append(f"{path} does not switch to its counterpart")
    for url in alts.values():
        target = urlsplit(url).path
        siblings = {tag["hreflang"]: tag["href"] for tag in pages[target].select('link[rel="alternate"][hreflang]')} if target in pages else {}
        if siblings != alts:
            errors.append(f"{path} has an asymmetric alternate {target}")
    for tag in doc.select("a[href], img[src], script[src], link[href], audio[src]"):
        url = tag.get("src", tag.get("href"))
        parts = urlsplit(url)
        if parts.netloc or parts.scheme:
            continue
        if tag.name == "a" and parts.path:
            if parts.path not in pages:
                errors.append(f"{path} has broken link {url}")
            elif parts.fragment and not pages[parts.path].find(id=parts.fragment):
                errors.append(f"{path} has broken fragment link {url}")
        if not parts.path and parts.fragment and not doc.find(id=parts.fragment):
            errors.append(f"{path} has broken fragment link {url}")
        if tag.name != "a" and parts.path.startswith("/") and not (DIST / parts.path.strip("/")).is_file():
            errors.append(f"{path} has missing asset {url}")
    if path.startswith(("/uk/", "/eu/")):
        if "₹" in doc.main.get_text() or "18% GST" in doc.main.get_text():
            errors.append(f"{path} contains India pricing")
    robots = doc.select_one('meta[name="robots"]')["content"]
    if ("noindex" not in robots) != (INDEX_SITE and path != "/404.html"):
        errors.append(f"{path} has inconsistent indexing directives")

xml = ElementTree.parse(DIST / "sitemap.xml")
sitemap = {e.text for e in xml.iter() if e.tag.endswith("}loc")}
linked = {ORIGIN + path for path in pages if path not in {"/", "/404.html"}}
if sitemap != linked:
    errors.append("Sitemap URLs differ from the generated pages")
if errors:
    for error, count in Counter(errors).items():
        print(error, f"({count})" if count > 1 else "")
    raise SystemExit(1)
print(f"Verified {len(pages) - 2} routes, canonical URLs, hreflang, sitemap and internal links/assets")
