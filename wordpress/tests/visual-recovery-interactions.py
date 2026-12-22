"""Exercise the published review without submitting booking forms."""
import argparse, json
from playwright.sync_api import sync_playwright
ap=argparse.ArgumentParser()
ap.add_argument('--base',default='https://answerfern-review.faloup-regional.pages.dev')
args=ap.parse_args()
with sync_playwright() as p:
 b=p.chromium.launch()
 for r in ('uk','eu'):
  page=b.new_page(viewport={'width':1440,'height':900})
  errors=[];page.on('pageerror',lambda e:errors.append(e.stack))
  page.goto(f'{args.base}/{r}/',wait_until='networkidle')
  player=page.locator('.afp-player').first
  player.locator('[data-afp-play]').click()
  page.wait_for_function("document.querySelector('.afp-player audio').currentTime > 0",timeout=15000)
  player.locator('[data-afp-play]').click()
  player.locator('[data-afp-chapters] button').nth(1).click()
  page.wait_for_function("document.querySelector('.afp-player audio').currentTime > 3")
  player.locator('[data-afp-play]').click()
  player.locator('[data-afp-seek]').fill('5')
  assert abs(player.locator('audio').evaluate('(a)=>a.currentTime')-5)<1
  player.locator('summary').click();assert player.locator('details').evaluate('(d)=>d.open')
  choice=page.locator('.fr-choice[data-type=appointment]')
  choice.locator('[data-state="1"]').click();assert 'Alternative appointment offered' in choice.inner_text()
  choice.locator('[data-accept]').click();assert 'Appointment confirmed' in choice.inner_text()
  choice.locator('[data-state="2"]').click();assert 'Human assistance requested' in choice.inner_text() and 'Appointment confirmed' not in choice.inner_text()
  lab=page.locator('.fr-lab');lab.locator('[data-greeting]').fill('Welcome to Cedar Services.')
  lab.locator('[data-tab="1"]').click();lab.locator('[data-hours]').fill('Open on Saturdays.')
  lab.locator('[data-tab="2"]').click();assert 'Open on Saturdays.' in lab.locator('[data-preview]').inner_text()
  lab.locator('[data-tab="0"]').click();assert lab.locator('[data-greeting]').input_value()=='Welcome to Cedar Services.'
  lab.locator('[data-tab="2"]').click();lab.locator('.afv-lab-link a').click()
  page.wait_for_url('**/try-fern/**',timeout=15000)
  build=page.locator('#build-fern [data-af-voice]')
  assert build.locator('[data-greeting]').count()==0
  assert build.locator('[data-business=opening_greeting]').input_value()=='Welcome to Cedar Services.'
  # All listed recordings must load and actually begin playback.
  recordings=page.locator('#listen-fern .afp-player')
  keys=recordings.locator('[data-afp-select] option').evaluate_all('(els)=>els.map(e=>e.value)')
  for key in keys:
   recordings.locator('[data-afp-select]').select_option(key)
   recordings.locator('[data-afp-play]').click()
   page.wait_for_function("()=>{const a=document.querySelector('#listen-fern audio');return a.currentTime>0 && !a.paused}",timeout=15000)
   recordings.locator('[data-afp-play]').click()
  page.goto(f'{args.base}/{r}/',wait_until='networkidle')
  enq=page.locator('.fr-enquiries');enq.locator('[data-filter="2"]').click()
  assert enq.locator('[data-row]').count()==2
  enq.locator('[data-row]').last.click();assert 'Sarah Miller' in enq.locator('.fr-row-detail').inner_text()
  hand=page.locator('.fr-choice[data-type=handover]')
  hand.locator('[data-state="1"]').click();assert 'Callback requested' in hand.inner_text()
  assert page.locator('.fr-handover-audio').is_visible()
  hand.locator('[data-state="2"]').click();assert 'Conversation closed' in hand.inner_text()
  analytics=page.locator('.fr-analytics');analytics.locator('[data-select-day="3"]').click()
  assert '18 of 22' in analytics.locator('[data-day-title]').inner_text()
  analytics.locator('[data-select-day="-1"]').click();assert '96 of 120' in analytics.inner_text()
  lang=page.locator('.fr-language-stories');lang.locator('[data-lang=de]').click()
  assert 'Natürlich' in lang.inner_text()
  lang.locator('[data-lang=nl]').click();assert 'Natuurlijk' in lang.inner_text()
  integ=page.locator('.fr-integrations');integ.locator('[data-destination="Sales records"]').click()
  assert 'Sales records workflow' in integ.inner_text() and 'undefined' not in integ.inner_text()
  for key,title in [('Scheduling','Scheduling workflow'),('Support','Support workflow')]:
   integ.locator('[data-destination="'+key+'"]').click()
   assert title in integ.inner_text()
  price=page.locator('[data-usage]');price.locator('[data-usage-calls]').fill('100')
  price.locator('[data-usage-seconds]').fill('20');price.locator('[data-usage-interval]').select_option('60')
  assert '100 illustrative billable minutes' in price.inner_text()
  page.goto(f'{args.base}/{r}/industry/',wait_until='networkidle')
  page.locator('[data-industry-search]').fill('healthcare')
  assert page.locator('[data-industry-card]:visible').count()>0
  page.locator('[data-industry-search]').fill('')
  page.locator('[data-industry-filter]').select_option('Appointments')
  assert 0<page.locator('[data-industry-card]:visible').count()<16
  page.goto(f'{args.base}/{r}/',wait_until='networkidle')
  other='eu' if r=='uk' else 'uk'
  sel=page.locator('[data-region-switch]');val=sel.locator('option').evaluate_all('(els)=>els.map(e=>e.value)')
  dest=next(v for v in val if f'/{other}/' in v)
  sel.select_option(dest);page.wait_for_url(f'**/{other}/')
  assert not errors, errors
  print(r, 'PASS',len(keys),'recordings, interactions, region navigation',flush=True)
  page.close()
 b.close()
