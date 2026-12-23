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
    "wholesale-brackets-CtgYspsb.webp",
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
    for name in ("seed.php", "seed-journey.php", "seed-refinement.php", "seed-voice.php", "seed-final.php", "layout-refinement.php", "layout-migration.php", "visual-layout.php", "visual-recovery.php", "visual-trust-layout.php", "remove-region-selector.php", "FINAL-EXPERIENCE-REPORT.md", "content.json", "README.md", "REFINEMENT-REPORT.md"):
        archive.write(ROOT / name, "answerfern-import/" + name)
    for path in sorted((ROOT / "legal-drafts").glob("*.md")):
        archive.write(path, "answerfern-import/legal-drafts/" + path.name)

voice_zip = OUT / "answerfern-voice.zip"
with ZipFile(voice_zip, "w", ZIP_DEFLATED) as archive:
    voice_root = ROOT / "voice"
    files = [voice_root / "answerfern-voice-experience.php", voice_root / "THIRD-PARTY-NOTICES.txt", voice_root / "config" / ".htaccess"]
    for folder, patterns in {
        "includes": ("*.php",),
        "config": ("*.json", "*.txt"),
        "assets/css": ("*.css",),
        "assets/js": ("voice.bundle.js","player.js",),
        "assets/audio": ("*.mp3",),
    }.items():
        for pattern in patterns:
            files.extend((voice_root / folder).glob(pattern))
    for path in sorted(files):
        archive.write(path, "answerfern-voice/" + path.relative_to(voice_root).as_posix())

print(voice_zip)
print(theme_zip)
print(seed_zip)

bundle = OUT / "answerfern-wordpress.zip"
with ZipFile(bundle, "w", ZIP_DEFLATED) as archive:
    for package in (theme_zip, voice_zip, seed_zip):
        archive.write(package, package.name)
    archive.writestr("INSTALL.txt", """Answer Fern WordPress installation

1. Back up your WordPress database and files.
2. Install and activate Elementor.
3. Upload answerfern-theme.zip under Appearance > Themes and activate it.
4. Upload answerfern-voice.zip under Plugins > Add New and activate it.
5. For a fresh site, extract answerfern-import.zip and run:
   wp eval-file /absolute/path/to/answerfern-import/seed.php
   Keep all extracted files together. Seeding can replace existing seeded layouts.
6. For an existing site, back up first and review migrations before running them.
   To remove the region selector from existing headers, run:
   wp eval-file /absolute/path/to/answerfern-import/remove-region-selector.php
7. Configure the voice Worker endpoint and production booking credentials on the host.
   No API keys are included in these archives.
8. Regenerate Elementor CSS and clear the host cache.

The bundle contains WordPress upload ZIPs and a WP-CLI import bundle.
""")
print(bundle)
