"""Check public recording playback and regional page rendering without starting paid live sessions."""
from playwright.sync_api import sync_playwright
import sys
base=sys.argv[1].rstrip('/') if len(sys.argv)>1 else 'https://answerfern-review.faloup-regional.pages.dev'
with sync_playwright() as pw:
 browser=pw.chromium.launch(args=['--autoplay-policy=no-user-gesture-required'])
 for region in ('uk','eu'):
  page=browser.new_page()
  page.goto(f'{base}/{region}/try-fern/',wait_until='domcontentloaded')
  audio=page.locator('audio').evaluate_all('(els) => [...new Set(els.map(e=>e.src))]')
  for url in audio:
   result=page.evaluate("""async url => {
    const a=new Audio(url);a.muted=true;
    try {
     await Promise.race([a.play(),new Promise((_,reject)=>setTimeout(()=>reject(Error('timeout')),15000))]);
     await new Promise(r=>setTimeout(r,300));
     const result={duration:a.duration,playing:!a.paused && a.currentTime>0};a.pause();return result;
    } catch(e){return {error:String(e)}}
   }""",url)
   assert result.get('playing') and result.get('duration',0)>0,(url,result)
  player=page.locator('.afv-player').first
  player.locator('[data-time]').nth(1).click()
  page.wait_for_timeout(300)
  print(region,len(audio),'distinct audio URLs played; timestamp controls',player.locator('[data-time]').count())
  page.close()
 browser.close()
