import argparse
from pathlib import Path
from tempfile import TemporaryDirectory
from zipfile import ZIP_DEFLATED, ZipFile

from build import DIST, ROOT


def worker_source():
    editorial = (ROOT / "cms" / "worker.mjs").read_text()
    market = (ROOT / "market.mjs").read_text()
    paths = (ROOT / "regional-paths.json").read_text().strip()
    middleware = (ROOT / "functions" / "_middleware.js").read_text()
    body = "\n".join(line for line in middleware.splitlines() if not line.startswith("import "))
    entry = """export default {
  fetch(request, env) {
    return editorialFetch(request, env, () => onRequest({ request, next: () => env.ASSETS.fetch(request) }));
  }
};
"""
    return f"{editorial}\n{market}\nconst regionalPaths = {paths};\n{body}\n{entry}"


def package(output):
    if not (DIST / "index.html").is_file():
        raise SystemExit("Run build.py and check.py before packaging.")
    output = output.resolve()
    if output.is_relative_to(DIST):
        raise SystemExit("Write the Cloudflare upload archive outside dist.")
    output.parent.mkdir(parents=True, exist_ok=True)
    with TemporaryDirectory(dir=output.parent) as staging:
        archive = Path(staging) / output.name
        with ZipFile(archive, "w", compression=ZIP_DEFLATED) as bundle:
            for file in sorted(DIST.rglob("*")):
                if file.is_file() and file != DIST / "_worker.js":
                    bundle.write(file, file.relative_to(DIST))
            bundle.writestr("_worker.js", worker_source())
        archive.replace(output)


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="Package a direct Cloudflare Pages upload")
    parser.add_argument("archive", type=Path)
    package(parser.parse_args().archive)
