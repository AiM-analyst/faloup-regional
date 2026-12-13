"""Localise the booking example and pair it with the matching recording."""

import json
import re
from pathlib import Path

from bs4 import BeautifulSoup, Comment

SOURCE = Path(__file__).resolve().parent / "source"
MARKET_DEMOS = {
    "uk": {"Asha": "Sophie", "Arjun": "Oliver", "Riverside Physio": "Riverside Physio"},
    "eu": {"Asha": "Amélie", "Arjun": "Luca", "Riverside Physio": "Brussels Physio"},
}
MOMENT_INPUTS = (1, 9, 12)
RECORDING_LABELS = {"uk": "British English demo", "eu": "English demo with French and Italian accents"}


def local_text(text, region):
    for origin, local in MARKET_DEMOS[region].items():
        text = text.replace(origin, local)
    return text


def dialogue(region):
    demo = BeautifulSoup((SOURCE / "pages" / "try-faloup.html").read_text(), "html.parser")
    return [
        (role.get_text(strip=True), local_text(line.get_text(" ", strip=True), region))
        for role, line in zip(demo.select(".sample-transcript dl dt"), demo.select(".sample-transcript dl dd"))
    ]


def localise_sample(main, region, path):
    if region not in MARKET_DEMOS:
        return
    for string in list(main.find_all(string=True)):
        if isinstance(string, Comment):
            continue
        text = local_text(str(string), region)
        if text != str(string):
            string.replace_with(text)
    for item in main.select("[aria-label], [title]"):
        for attr in ("aria-label", "title"):
            if item.has_attr(attr):
                item[attr] = local_text(item[attr], region)
    if path not in {"/", "/try-faloup"}:
        return
    assets = SOURCE / "public" / "assets"
    mp3_name = f"booking-{region}.mp3"
    timing = assets / f"booking-{region}.json"
    ready = (assets / mp3_name).is_file() and timing.is_file()
    for audio in main.select(".trial-sample audio"):
        sample = audio.parent
        if not ready:
            for control in sample.select("audio, .transport, .sample-moments, ul"):
                control.decompose()
            continue
        audio["src"] = f"/assets/{mp3_name}"
        for mark, time in zip(sample.select("button[aria-pressed]"), json.loads(timing.read_text())):
            seconds = int(time)
            stamp = f"{seconds // 60}:{seconds % 60:02d}"
            mark["data-seek"] = str(time)
            mark["aria-label"] = re.sub(r"\d+:\d+$", stamp, mark["aria-label"])
            label = mark.find(string=lambda text: text and re.fullmatch(r"\d+:\d+", text))
            if label:
                label.replace_with(stamp)
    for caption in main.select(".sample-caption > span"):
        caption.string = RECORDING_LABELS[region] if ready else "Demo transcript"
    if not ready:
        for note in main.select(".trial-recorded p"):
            if "Play the whole call" in note.get_text():
                note.string = "Open the transcript to follow the conversation."
        for button in main.select('button[aria-label*="0:"]'):
            row = button.find_parent("li")
            (row or button).decompose()
