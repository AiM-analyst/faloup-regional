"""Create installable Answer Fern WordPress theme and seed bundles."""

from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED

ROOT = Path(__file__).resolve().parent
ASSETS = ROOT.parent / "source" / "public" / "assets"
THEME_ASSETS = (
    "answer-fern-handover.png",
    "answer-fern-hero.webp",
    "answer-fern-icon.png",
    "answer-fern-social.png",
    "booking-eu.mp3",
    "booking-uk.mp3",
    "dm-sans-latin-wght-normal-Xz1IZZA0.woff2",
)
OUT = ROOT / "build"
OUT.mkdir(exist_ok=True)

theme_zip = OUT / "answerfern-theme.zip"
with ZipFile(theme_zip, "w", ZIP_DEFLATED) as archive:
    for path in sorted((ROOT / "theme").rglob("*")):
        if path.is_file() and path.name != ".DS_Store":
            archive.write(path, "answerfern/" + path.relative_to(ROOT / "theme").as_posix())
    for name in THEME_ASSETS:
        archive.write(ASSETS / name, "answerfern/assets/" + name)

seed_zip = OUT / "answerfern-import.zip"
with ZipFile(seed_zip, "w", ZIP_DEFLATED) as archive:
    for name in ("seed.php", "seed-journey.php", "seed-refinement.php", "content.json", "README.md", "REFINEMENT-REPORT.md"):
        archive.write(ROOT / name, "answerfern-import/" + name)
    for path in sorted((ROOT / "legal-drafts").glob("*.md")):
        archive.write(path, "answerfern-import/legal-drafts/" + path.name)

print(theme_zip)
print(seed_zip)
