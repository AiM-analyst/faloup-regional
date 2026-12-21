"""Non-billable final experience checks. Optional base URL argument."""
from playwright.sync_api import sync_playwright
import sys
from playwright.sync_api import TimeoutError as BrowserTimeout
def navigate(page,url):
 for attempt in range(3):
  try:
   page.goto(url,wait_until="commit",timeout=60000)
   page.locator("main").wait_for(timeout=60000)
   return
  except BrowserTimeout:
   if attempt==2: raise

base=(sys.argv[1] if len(sys.argv)>1 else 'http://127.0.0.1:8765').rstrip('/')
with sync_playwright() as p:
 browser=p.chromium.launch()
 for region in ['uk','eu']:
  for width,height in [(1440,1000),(768,1024),(390,844)]:
   page=browser.new_page(viewport={'width':width,'height':height})
   if base.startswith('https://'):
    page.route('**/*',lambda route: route.abort() if not route.request.url.startswith(base) else route.continue_())
   errors=[];page.on('pageerror',lambda e:errors.append(str(e)))
   navigate(page,f'{base}/{region}/')
   assert 'Your customers call. Your business keeps moving.' in page.locator('h1').inner_text()
   assert page.locator('a[href="#listen-fern"]').count() or page.get_by_text('Hear Fern in action',exact=True).count()
   assert page.locator('#listen-fern audio').count()>0
   assert page.locator('.fr-analytics').count()==1
   analytics=page.locator('.fr-analytics')
   analytics.locator('[data-select-day="3"]').click()
   assert '18 of 22' in analytics.inner_text()
   assert analytics.locator('.fr-metrics strong').all_inner_texts()==['22','18','6','8','4','4']
   choice=page.locator('.fr-choice[data-type="appointment"]')
   choice.locator('[data-state="2"]').click()
   assert 'Handover requested' in choice.inner_text() and 'Appointment confirmed' not in choice.inner_text()
   handover=page.locator('.fr-choice[data-type="handover"]')
   handover.locator('[data-state="1"]').click()
   assert 'Callback requested' in handover.inner_text()
   handover.locator('[data-state="2"]').click()
   assert 'No callback arranged' in handover.inner_text()
   lab=page.locator('.fr-lab');lab.locator('[data-tab="0"]').click()
   lab.locator('[data-greeting]').fill('Hello from Northbridge.')
   lab.locator('[data-tab="1"]').click();lab.locator('[data-hours]').fill('Open on Saturday until 2 pm.')
   lab.locator('[data-tab="2"]').click()
   assert 'Northbridge' in lab.locator('[data-preview]').inner_text()
   enquiries=page.locator('.fr-enquiries');enquiries.locator('[data-filter="3"]').click()
   assert '2 enquiries' in enquiries.inner_text()
   language=page.locator('.fr-language-stories');language.locator('[data-language-choice="de"]').click()
   language.locator('[data-language-panel="de"]').wait_for(state='visible')
   assert not language.locator('[data-language-panel="fr"]').is_visible()
   assert 'language=de' in language.locator('[data-language-panel="de"] a').last.get_attribute('href')
   assert page.evaluate('document.documentElement.scrollWidth')<=width+1
   lab_link=page.locator('.afv-lab-link a');lab_link.click(no_wait_after=True)
   page.wait_for_url('**/try-fern/?workflow=custom#build-fern',wait_until='domcontentloaded',timeout=60000)
   assert page.locator('#build-fern [data-business="opening_greeting"]').input_value()=='Hello from Northbridge.'
   assert page.locator('#build-fern [data-business="approved_information"]').input_value()=='Open on Saturday until 2 pm.'
   navigate(page,f'{base}/{region}/try-fern/?workflow=multilingual&language=nl#speak-fern')
   panel=page.locator('#speak-fern [data-af-voice]')
   assert panel.locator('[data-language]').input_value()=='nl'
   assert panel.locator('[data-workflow-select]').input_value()=='multilingual'
   assert page.locator('#build-fern [data-business]').count()==9
   page.locator('#build-fern [data-business=business_name]').fill('Northbridge Services')
   assert 'Northbridge Services' in page.locator('#build-fern [data-config-preview]').inner_text()
   navigate(page,f'{base}/{region}/pricing/')
   assert page.get_by_text('Speak to our team for regional pricing.').count()==1
   navigate(page,f'{base}/{region}/industry/')
   assert page.locator('[data-industry-card]').count()==16
   page.locator('[data-industry-search]').fill('healthcare')
   assert page.locator('[data-industry-card]:visible').count()==1
   assert not errors,errors
   print(region,width,'passed',flush=True)
   page.close()
 browser.close()
