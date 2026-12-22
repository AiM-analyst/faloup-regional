"""Capture the published regional review and its corrected sections."""
import argparse
from pathlib import Path
import time
from playwright.sync_api import sync_playwright

parser=argparse.ArgumentParser()
parser.add_argument("--base",default="https://answerfern-review.faloup-regional.pages.dev")
parser.add_argument("--output",default="wordpress/screenshots/visual-recovery")
args=parser.parse_args()
out=Path(args.output);out.mkdir(parents=True,exist_ok=True)
sections={
 "problem":".fr-problem-cards","appointment":".fr-layout-section:has(.afp-player)",
 "adaptability":'.fr-choice[data-type="appointment"]',"knowledge":".fr-lab",
 "enquiries":".fr-enquiries","handover":'.fr-choice[data-type="handover"]',
 "record":".fr-call-record","analytics":".fr-analytics","languages":".fr-language-stories",
 "integrations":".fr-integrations","industries":".fr-sectors",
 "try-fern":".fr-experience-cards","pricing":".fr-pricing",
 "trust":".fr-trust","guides":".fr-guides","conversion":".fr-pattern-conversion:last-of-type",
 "footer":".fr-footer"
}
# Match grid containers through their contents if the shortcode uses a different class.
fallback={"trust":".fr-layout-section:has(a[href*='/trust/'])",
          "guides":".fr-pattern-wide:has(a[href*='/guides/'])",
          "conversion":".fr-pattern-conversion:has(h2:has-text('Let’s make every conversation count.'))"}
with sync_playwright() as p:
 browser=p.chromium.launch()
 for region in ("uk","eu"):
  for width,height in [(1440,900),(1280,800),(1024,768),(768,1024),(390,844),(375,812)]:
   page=browser.new_page(viewport={"width":width,"height":height},device_scale_factor=1)
   for attempt in range(5):
    response=page.goto(f"{args.base}/{region}/",wait_until="networkidle")
    if response and response.ok and page.locator(".fr-hero").count():break
    time.sleep(2)
   else:raise RuntimeError(f"Regional homepage unavailable: {region} {width}")
   page.evaluate("""async()=>{await document.fonts.ready;document.querySelectorAll('img').forEach(i=>i.loading='eager');await Promise.all([...document.images].map(i=>i.decode().catch(()=>{})))}""")
   page.screenshot(path=str(out/f"{region}-{width}-viewport.jpg"),type="jpeg",quality=82,animations="disabled")
   width_info=page.evaluate("({viewport:innerWidth,document:document.documentElement.scrollWidth,body:document.body.scrollWidth,broken:[...document.images].filter(i=>!i.naturalWidth).map(i=>i.src)})")
   print(region,width,width_info,flush=True)
   if width==1440:
    page.screenshot(path=str(out/f"{region}-1440-full.jpg"),type="jpeg",quality=75,full_page=True,animations="disabled")
   if width in (1440,390):
    for name,selector in sections.items():
     loc=page.locator(selector).first
     if not loc.count() and name in fallback:loc=page.locator(fallback[name]).first
     if not loc.count():
      print("MISSING SECTION",name,flush=True);continue
     loc.screenshot(path=str(out/f"{region}-{width}-{name}.jpg"),type="jpeg",quality=82,animations="disabled")
   if width in (1440,390):
    page.goto(f"{args.base}/{region}/industry/",wait_until="networkidle")
    page.evaluate("""async()=>{document.querySelectorAll('img').forEach(i=>i.loading='eager');await Promise.all([...document.images].map(i=>i.decode().catch(()=>{})))}""")
    page.locator(".fr-sectors").first.screenshot(path=str(out/f"{region}-{width}-directory.jpg"),type="jpeg",quality=80,animations="disabled")
   page.close()
 browser.close()
