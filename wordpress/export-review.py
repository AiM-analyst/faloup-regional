"""Create a view-only static snapshot of the local WordPress pages for review."""

from collections import deque
from pathlib import Path
from urllib.parse import urljoin, urlsplit
from urllib.request import urlopen
from xml.etree import ElementTree
import argparse
import re
import os

from bs4 import BeautifulSoup


ORIGIN = "http://127.0.0.1:8765"
LEGAL = {"terms", "cookies", "delivery", "refunds", "telecom-compliance"}


def read(url):
    with urlopen(url, timeout=20) as response:
        return response.read()


def local_path(url, base):
    full = urljoin(base, url)
    parsed = urlsplit(full)
    if parsed.netloc != urlsplit(ORIGIN).netloc:
        return None
    return parsed.path


def add_assets_from_css(css, path, pending):
    for match in re.findall(r"url\(\s*['\"]?([^)'\"]+)", css):
        if match.startswith("data:"):
            continue
        target = local_path(match, ORIGIN + path)
        if target and target.startswith(("/wp-content/", "/wp-includes/")):
            pending.append(target)


def export_page(url, output, pending):
    path = urlsplit(url).path
    soup = BeautifulSoup(read(url), "html.parser")
    for tag in list(soup.find_all("script")):
        if tag.get("id") not in {"answerfern-interactions-js", "answerfern-voice-js", "answerfern-player-js"}:
            tag.decompose()
    for tag in list(soup.find_all("link")):
        rel = tag.get("rel", [])
        if any(value in rel for value in ("canonical", "alternate", "EditURI", "shortlink")):
            tag.decompose()
    for tag in list(soup.find_all("meta")):
        if tag.get("property") in {"og:url", "article:published_time", "article:modified_time"}:
            tag.decompose()
    robots = soup.new_tag("meta", attrs={"name": "robots", "content": "noindex,nofollow,noarchive"})
    soup.head.append(robots)
    style = soup.new_tag("style")
    style.string = ".review-note{padding:18px 22px;border:1px solid #b5d3c3;border-radius:12px;background:#f7f7ef;color:#214038}"
    soup.head.append(style)

    leaf = path.rstrip("/").split("/")[-1]
    if leaf in LEGAL:
        regions = [element for element in soup.body.find_all(recursive=False)
                   if "elementor" in element.get("class", [])]
        if len(regions) not in (2, 3):
            raise SystemExit(f"Unexpected legal page structure: {path}")
        placeholder = soup.new_tag("main", attrs={"style": "max-width:980px;margin:100px auto;padding:0 24px;min-height:35vh"})
        heading = soup.new_tag("h1")
        heading.string = "Legal text under review"
        paragraph = soup.new_tag("p")
        paragraph.string = "The UK and EU legal pages will be published after approval."
        placeholder.append(heading)
        placeholder.append(paragraph)
        regions[1 if len(regions) == 3 else 0].replace_with(placeholder)
        for meta in soup.find_all("meta"):
            if meta.get("name", "").lower() == "description" or meta.get("property", "").lower() == "og:description":
                meta["content"] = "Legal text is under review."
    if leaf in {"book-call", "sign-in"}:
        for form in soup.find_all("form"):
            form.attrs.pop("action", None)
            form.attrs.pop("method", None)
            for field in form.find_all(["input", "select", "textarea", "button"]):
                field["disabled"] = "disabled"
            note = soup.new_tag("p", attrs={"class": "review-note"})
            note.string = "Booking is available on the connected WordPress site. This preview cannot submit requests."
            form.insert_before(note)
        for turnstile in soup.select(".fern-booking-turnstile"):
            turnstile.decompose()

    for trial in soup.select("[data-af-voice]"):
        trial["data-api"] = "https://answerfern-voice-api.abdullah-iyandamusa-c8a.workers.dev"
    if os.environ.get("ANSWERFERN_AUDIO_RIGHTS_CONFIRMED") != "1":
        for player in soup.select(".afv-player"):
            note = soup.new_tag("p", attrs={"class": "afv-note"})
            note.string = "The recording is awaiting publication approval."
            player.replace_with(note)

    for tag in soup.find_all(True):
        for key in ("href", "src", "poster", "data-src", "srcset", "value"):
            value = tag.get(key)
            if not isinstance(value, str):
                continue
            if ORIGIN in value:
                tag[key] = value.replace(ORIGIN, "")
                for match in re.findall(r"/wp-(?:content|includes)/[^\s,'\"]+", tag[key]):
                    pending.append(urlsplit(match).path)
        if tag.get("style") and ORIGIN in tag["style"]:
            tag["style"] = tag["style"].replace(ORIGIN, "")
        if tag.name in {"link", "script", "img", "audio", "source"}:
            for key in ("href", "src"):
                value = tag.get(key, "")
                if value.startswith(("/wp-content/", "/wp-includes/")):
                    pending.append(urlsplit(value).path)

    html = str(soup).replace(ORIGIN, "")
    target = output / path.lstrip("/") / "index.html"
    target.parent.mkdir(parents=True, exist_ok=True)
    target.write_text(html)


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("output", type=Path)
    args = parser.parse_args()
    output = args.output.resolve()
    if output.exists():
        raise SystemExit("Choose an empty output directory")
    output.mkdir(parents=True)
    sitemap = ElementTree.fromstring(read(ORIGIN + "/wp-sitemap-posts-page-1.xml"))
    pages = [entry.text for entry in sitemap.iter() if entry.tag.endswith("loc") and entry.text.startswith((ORIGIN + "/uk/", ORIGIN + "/eu/"))]
    pending = deque()
    for page in pages:
        export_page(page, output, pending)
    seen = set()
    while pending:
        path = pending.popleft()
        if path in seen:
            continue
        seen.add(path)
        try:
            data = read(ORIGIN + path)
        except Exception as exc:
            raise SystemExit(f"Asset failed: {path}: {exc}") from exc
        target = output / path.lstrip("/")
        target.parent.mkdir(parents=True, exist_ok=True)
        target.write_bytes(data)
        if target.suffix == ".css":
            add_assets_from_css(data.decode("utf-8", "replace"), path, pending)
    (output / "index.html").write_text('<meta http-equiv="refresh" content="0;url=/uk/"><a href="/uk/">View Answer Fern</a>')
    (output / "robots.txt").write_text("User-agent: *\nDisallow: /\n")
    (output / "_headers").write_text("/*\n  X-Robots-Tag: noindex, nofollow, noarchive\n")
    (output / "_redirects").write_text(
        "/uk/sign-in/ https://app.answerfern.com/ 302\n"
        "/eu/sign-in/ https://app.answerfern.com/ 302\n"
    )
    print(f"Exported {len(pages)} regional pages and {len(seen)} assets to {output}")


if __name__ == "__main__":
    main()
