from playwright.sync_api import sync_playwright
from urllib.request import urlopen
from xml.etree import ElementTree as ET
base='http://127.0.0.1:8765'
with sync_playwright() as pw:
 b=pw.chromium.launch()
 for r in ['uk','eu']:
  p=b.new_page(viewport={'width':1440,'height':900}); errors=[];p.on('pageerror',lambda e:errors.append(str(e)))
  p.goto(f'{base}/{r}/',wait_until='domcontentloaded')
  assert p.locator('h1').inner_text().startswith('Your customers call.')
  for typ in ['appointment','handover','record']:
   panel=p.locator('.fr-choice[data-type="'+typ+'"]')
   for button in panel.locator('[data-state]').all():button.click()
  ap=p.locator('.fr-choice[data-type="appointment"]');ap.locator('[data-state="1"]').click();ap.locator('[data-accept]').click();assert 'Confirmed' in ap.inner_text()
  lab=p.locator('.fr-lab');lab.locator('[data-tab="1"]').click();lab.locator('[data-hours]').fill('10:00–16:00');lab.locator('[data-tab="2"]').click();assert '10:00–16:00' in lab.locator('[data-preview]').inner_text()
  en=p.locator('.fr-enquiries');en.locator('[data-filter="2"]').click();assert '2 enquiries' in en.inner_text();en.locator('[data-row]').last.click()
  an=p.locator('.fr-analytics');an.locator('[data-select-day="3"]').click();assert '18 of 22' in an.inner_text();an.locator('[data-select-day="-1"]').click()
  for typ in ['.fr-language','.fr-choice[data-type="integrations"]']:
   for x in p.locator(typ+' [data-state]').all():x.click()
  p.locator('[data-region-switch]').select_option(label='Europe — English' if r=='uk' else 'United Kingdom — English')
  p.wait_for_url('**/'+('eu' if r=='uk' else 'uk')+'/')
  p.goto(f'{base}/{r}/pricing/',wait_until='domcontentloaded');p.locator('[data-cost="calls"]').fill('2000')
  p.goto(f'{base}/{r}/industry/',wait_until='domcontentloaded');p.locator('[data-industry-search]').fill('healthcare');assert p.locator('[data-industry-card]:visible').count()==1
  p.goto(f'{base}/{r}/try-fern/',wait_until='domcontentloaded');p.locator('.fr-try [data-workflow]').select_option('3');p.locator('.fr-try [data-restart]').click()
  p.goto(f'{base}/{r}/book-call/',wait_until='domcontentloaded');assert p.locator('.fr-demo form').count()==1
  print(r,'interactive checks passed',errors)
  p.close()
 for width in [390,768,1024]:
  p=b.new_page(viewport={'width':width,'height':850});p.goto(base+'/uk/',wait_until='domcontentloaded')
  p.locator('.fern-menu-button').click();assert p.get_by_role('link',name='Features',exact=True).first.is_visible()
  print('viewport',width,'scroll',p.evaluate('document.documentElement.scrollWidth'), 'menu OK')
  p.close()
 b.close()
