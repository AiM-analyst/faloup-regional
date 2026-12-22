document.addEventListener('click', (event) => {
  const button = event.target.closest('.fern-menu-button');
  if (!button) return;
  const header = button.closest('.fern-header');
  const open = header.classList.toggle('fern-menu-open');
  button.setAttribute('aria-expanded', String(open));
  button.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
});

function updateFernCalculator(panel) {
  const input = panel.querySelector('input');
  const seconds = Math.max(1, Math.min(36000, Number(input.value) || 1));
  const segments = Math.ceil(seconds / 30);
  const currency = panel.dataset.currency;
  panel.querySelector('[data-result="pay"]').textContent = currency + (segments * Number(panel.dataset.pay)).toFixed(2);
  panel.querySelector('[data-result="starter"]').textContent = currency + (segments * Number(panel.dataset.starter)).toFixed(2);
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.fern-call-calculator').forEach(updateFernCalculator);
  document.querySelectorAll('.fern-call-listen').forEach((player) => {
    const audio = player.querySelector('audio');
    const button = player.querySelector('.fern-audio-toggle');
    const seek = player.querySelector('input[type="range"]');
    const time = player.querySelector('.fern-audio-time');
    const wave = player.querySelector('.fern-audio-wave');
    if (!audio || !button || !seek || !time || !wave) return;
    for (let index = 0; index < 56; index += 1) {
      const bar = document.createElement('i');
      bar.style.setProperty('--bar-height', `${22 + ((index * 37 + index * index * 11) % 70)}%`);
      wave.append(bar);
    }
    player.classList.add('fern-audio-ready');
    const format = (seconds) => `${Math.floor(seconds / 60)}:${String(Math.floor(seconds % 60)).padStart(2, '0')}`;
    const update = () => {
      const duration = Number.isFinite(audio.duration) ? audio.duration : 0;
      const percent = duration ? (audio.currentTime / duration) * 100 : 0;
      seek.value = String(percent);
      time.textContent = `${format(audio.currentTime)} / ${format(duration)}`;
      const played = Math.round((percent / 100) * wave.children.length);
      Array.from(wave.children).forEach((bar, index) => bar.classList.toggle('played', index < played));
      button.textContent = audio.paused ? '▶' : 'Ⅱ';
      button.setAttribute('aria-label', audio.paused ? 'Play recorded call' : 'Pause recorded call');
      player.classList.toggle('fern-audio-playing', !audio.paused);
    };
    button.addEventListener('click', () => { if (audio.paused) audio.play(); else audio.pause(); });
    seek.addEventListener('input', () => { if (Number.isFinite(audio.duration)) audio.currentTime = (Number(seek.value) / 100) * audio.duration; });
    ['loadedmetadata', 'timeupdate', 'play', 'pause', 'ended'].forEach((name) => audio.addEventListener(name, update));
    update();
  });
});
document.addEventListener('input', (event) => {
  const panel = event.target.closest('.fern-call-calculator');
  if (panel) updateFernCalculator(panel);
});

function updateJourneyPrice(panel) {
  const input=key=>panel.querySelector('[data-price-input="'+key+'"]').value;
  const bounded=(key,min,max)=>Math.max(min,Math.min(max,Number(input(key))||0));
  const calls=Math.floor(bounded('calls',1,10000)), seconds=bounded('seconds',1,3600);
  const units=calls*Math.ceil(seconds/30), pay=units*Number(panel.dataset.pay);
  const usage=units*Number(panel.dataset.starter), fee=Number(panel.dataset.fee);
  const extra=bounded('numbers',0,100)*bounded('numberfee',0,10000)+bounded('transfers',0,100000)*bounded('transferfee',0,10000);
  const tax=bounded('tax',0,100)/100;
  const money=n=>panel.dataset.currency+n.toLocaleString('en-GB',{minimumFractionDigits:2,maximumFractionDigits:2});
  const results={pay,usage,fee,extra,paytotal:(pay+extra)*(1+tax),total:(fee+Math.max(0,usage-fee)+extra)*(1+tax)};
  panel.querySelectorAll('[data-price-result]').forEach(el=>el.textContent=money(results[el.dataset.priceResult]));
  panel.querySelector('.fj-price-detail').textContent=calls+' calls × '+Math.ceil(seconds/30)+' units = '+units+' units. Totals include only the charges and tax entered above.';
}
document.addEventListener('DOMContentLoaded',()=>document.querySelectorAll('.fj-price').forEach(updateJourneyPrice));
document.addEventListener('click',event=>{
  const choice=event.target.closest('[data-choice]');
  if (choice) {
    const panel=choice.closest('.fj-panel'), choices=JSON.parse(panel.dataset.choices);
    const c=choices[Number(choice.dataset.choice)];
    panel.querySelectorAll('[data-choice]').forEach(b=>b.setAttribute('aria-pressed',String(b===choice)));
    const result=panel.querySelector('.fj-result');
    result.querySelector('h4').textContent=c[1];
    result.querySelectorAll('p')[0].textContent=c[2];
    result.querySelector('.fj-outcome').textContent=c[3];
  }
  const day=event.target.closest('[data-day]');
  if (day) {
    const panel=day.closest('.fj-analytics'), d=JSON.parse(panel.dataset.days)[Number(day.dataset.day)];
    panel.querySelectorAll('[data-day]').forEach(b=>b.setAttribute('aria-pressed',String(b===day)));
    panel.querySelector('.fj-day-title').textContent=d[0]+': '+d[1]+' calls';
    panel.querySelector('.fj-day-desc').textContent=d[2]+' bookings, '+d[3]+' callbacks and '+d[4]+' other outcomes.';
    panel.querySelectorAll('[data-metric]').forEach(x=>x.textContent=d[Number(x.dataset.metric)]);
  }
});
document.addEventListener('input',event=>{
  const panel=event.target.closest('.fj-price');
  if(panel) updateJourneyPrice(panel);
});
function updateFernLab(panel) {
  const value=key=>panel.querySelector('[data-lab="'+key+'"]').value.trim();
  const question=value('question');
  const reply=question==='hours' ? 'Our opening hours are '+(value('hours')||'not yet supplied')+'.' :
    question==='person' ? 'I can check whether a colleague is available.' : 'I can ask a colleague to help with that.';
  panel.querySelector('[data-lab-result]').textContent=(value('greeting')||'Greeting not supplied')+' '+reply;
}
document.addEventListener('DOMContentLoaded',()=>document.querySelectorAll('.fj-lab').forEach(updateFernLab));
document.addEventListener('input',event=>{
  const panel=event.target.closest('.fj-lab');
  if(panel) updateFernLab(panel);
});

function renderRefState(panel, index=0, accepted=false) {
  const states=JSON.parse(panel.dataset.states), state=states[index];
  panel.querySelectorAll('[data-state]').forEach(b=>b.setAttribute('aria-pressed',String(Number(b.dataset.state)===index)));
  const target=panel.querySelector('.fr-state-result');
  target.replaceChildren();
  const add=(tag,txt)=>{const el=document.createElement(tag);el.textContent=txt;target.append(el);return el;};
  if(panel.dataset.type==='appointment'){
    const s=state;
    add('p','Maya: '+s[1][0]); add('p','Fern: '+s[1][1]);
    const done=index===1 && accepted;
    const time=location.pathname.startsWith('/uk/')?'4:30 pm':'16:30';
    add('h4',done?'Appointment confirmed':s[2]);
    add('p',done?'Fern: Your appointment is confirmed for Thursday at '+time+'.':'Customer: Maya · Appointment: '+s[3]+' · Status: '+s[4]);
    if(index===1 && !done){const b=add('button','Accept this time');b.type='button';b.dataset.accept='1';}
    if(done) add('p','Customer: Maya · Appointment: Thursday, '+time+' · Status: Confirmed');
  } else if(panel.dataset.type==='handover') {
    const flow=document.createElement('div');flow.className='fr-flow-steps fr-handover-flow';
    const labels=['Customer request','Fern checks availability',['Human transfer','Callback','Conversation closure'][index]];
    const values=['Speak to an engineer',state[1][0],state[2]];
    labels.forEach((label,i)=>{const step=document.createElement('div'),h=document.createElement('strong'),p=document.createElement('span');h.textContent=label;p.textContent=values[i];step.append(h,p);flow.append(step);});
    target.append(flow);add('h4',state[2]);add('p',state[1][1]);add('p',state[3]);
  } else {
    add('h4',state[2]); (Array.isArray(state[1])?state[1]:[state[1]]).forEach(t=>add('p',t));
    add('p',state[3]+(panel.dataset.type==='record'?' · '+state[4]:''));
  }
}
function renderLanguage(panel,index=0){
  const state=JSON.parse(panel.dataset.states)[index], target=panel.querySelector('.fr-state-result');
  target.replaceChildren();
  [state[4],...state[1]].forEach((t,i)=>{const el=document.createElement('p');el.textContent=t; if(!i)el.className='fr-translation';target.append(el);});
  panel.querySelectorAll('[data-state]').forEach(b=>b.setAttribute('aria-pressed',String(Number(b.dataset.state)===index)));
}
function renderEnquiries(panel,filter=0,selected=0){
  const rows=JSON.parse(panel.dataset.rows), statuses=['','Enquiry qualified','Callback requested','Follow-up required','No further action'];
  const visible=rows.map((r,i)=>[r,i]).filter(([r])=>!filter||r[2]===statuses[filter]);
  panel.querySelectorAll('[data-filter]').forEach(b=>b.setAttribute('aria-pressed',String(Number(b.dataset.filter)===filter)));
  panel.querySelector('.fr-count').textContent=visible.length+' enquiries';
  const list=panel.querySelector('.fr-row-list'), detail=panel.querySelector('.fr-row-detail');
  list.replaceChildren();
  if(!visible.some(([,i])=>i===selected))selected=visible[0]?.[1];
  visible.forEach(([r,i])=>{
   const b=document.createElement('button');b.type='button';b.dataset.row=String(i);b.dataset.currentFilter=String(filter);b.setAttribute('aria-pressed',String(i===selected));
   r.slice(0,4).forEach(v=>{const cell=document.createElement('span');cell.textContent=v;b.append(cell);});list.append(b);
  });
  const r=rows[selected];detail.replaceChildren();
  if(r){const title=document.createElement('strong');title.textContent=r[0];detail.append(title);
   const p=document.createElement('p');p.textContent=r[4];detail.append(p);}

}
function renderRefLab(panel){
  const q=Number(panel.querySelector('[data-question]').value), greeting=panel.querySelector('[data-greeting]').value, hours=panel.querySelector('[data-hours]').value;
  const reply=q===0?hours:q===1?'I can help you with that request. Let me check the options.':'Of course. Let me check whether a member of the team is available.';
  panel.querySelector('[data-preview]').textContent=greeting+' '+reply;
}
function renderRefAnalytics(panel,index=-1){
  const days=JSON.parse(panel.dataset.days), d=index<0?[null,120,33,45,18,24]:days[index];
  const answered=d[1]-d[5], rate=Math.round(answered/d[1]*100);
  panel.querySelector('[data-day-title]').textContent=index<0?'96 of 120 calls were answered.':answered+' of '+d[1]+' calls were answered on '+d[0]+'.';
  panel.querySelector('[data-day-copy]').textContent=d[2]+' calls ended in an appointment, '+d[3]+' questions were resolved and '+d[4]+' customers requested a callback.';
  panel.querySelectorAll('[data-select-day]').forEach(b=>b.setAttribute('aria-pressed',String(Number(b.dataset.selectDay)===index)));
  const values=[d[1],answered,d[2],d[3],d[4],d[5]];
  panel.querySelectorAll('.fr-metrics strong').forEach((el,i)=>el.textContent=values[i]);
}
document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('.fr-choice').forEach(p=>renderRefState(p));
  document.querySelectorAll('.fr-language').forEach(p=>renderLanguage(p));
  document.querySelectorAll('.fr-enquiries').forEach(p=>renderEnquiries(p));
  document.querySelectorAll('.fr-lab').forEach(renderRefLab);
});
document.addEventListener('click',e=>{
  const state=e.target.closest('[data-state]');
  if(state){const p=state.closest('[data-states]'); if(p.classList.contains('fr-language'))renderLanguage(p,Number(state.dataset.state));else renderRefState(p,Number(state.dataset.state));}
  const accept=e.target.closest('[data-accept]');if(accept)renderRefState(accept.closest('.fr-choice'),1,true);
  const filter=e.target.closest('[data-filter]');if(filter)renderEnquiries(filter.closest('.fr-enquiries'),Number(filter.dataset.filter));
  const row=e.target.closest('[data-row]');if(row)renderEnquiries(row.closest('.fr-enquiries'),Number(row.dataset.currentFilter),Number(row.dataset.row));
  const tab=e.target.closest('[data-tab]');if(tab){const p=tab.closest('.fr-lab');p.querySelectorAll('[data-tab]').forEach(b=>b.setAttribute('aria-pressed',String(b===tab)));p.querySelectorAll('[data-pane]').forEach(s=>s.hidden=s.dataset.pane!==tab.dataset.tab);renderRefLab(p);}
  const day=e.target.closest('[data-select-day]');if(day)renderRefAnalytics(day.closest('.fr-analytics'),Number(day.dataset.selectDay));
});
document.addEventListener('input',e=>{const p=e.target.closest('.fr-lab');if(p)renderRefLab(p);});
function renderRefPrice(p){
 const rates=JSON.parse(p.dataset.rates), val=k=>Math.max(0,Number(p.querySelector('[data-cost="'+k+'"]')?.value)||0);
 const calls=val('calls'), short=Math.round(calls*Math.min(100,val('short'))/100), transfers=Math.round(calls*Math.min(100,val('transfer'))/100);
 const interval=Number(rates.interval)||30, minutes=(short*interval+(calls-short)*Math.ceil(Math.max(31,val('seconds'))/interval)*interval)/60;
 const n=k=>rates[k]===''?null:Number(rates[k]), cost=(k,m)=>n(k)===null?null:n(k)*m;
 const money=n=>n===null?'Rate awaiting confirmation':p.dataset.currency+n.toFixed(2);
 const tele=cost('telephony',minutes), transfer=cost('transfer',transfers*val('transferseconds')/60), numbers=cost('number',val('numbers'));
 const pay=cost('pay',minutes), usage=cost('starter',minutes), fee=n('subscription'), credit=n('credit');
 const sum=(...a)=>a.some(x=>x===null)?null:a.reduce((x,y)=>x+y,0);
 const additional=usage===null||credit===null?null:Math.max(0,usage-credit);
 const rows=[['Billed AI minutes',minutes.toFixed(2)],['Pay as you go AI voice usage',money(pay)],['Starter AI voice usage',money(usage)],['Subscription charges',money(fee)],['Included usage credit',money(credit)],['Additional usage',money(additional)],['Telephony',money(tele)],['Transfers',money(transfer)],['Telephone numbers',money(numbers)],['Pay as you go total, excluding tax',money(sum(pay,tele,transfer,numbers))],['Starter total, excluding tax',money(sum(fee,additional,tele,transfer,numbers))]];
 const out=p.querySelector('.fr-cost-result');out.replaceChildren();
 rows.forEach(([k,v])=>{const row=document.createElement('p');row.textContent=k+': '+v;out.append(row);});
 const note=document.createElement('small');note.textContent='Calls of 30 seconds or less are assumed to last 20 seconds. Each call is rounded separately to the configured '+interval+' second interval.';out.append(note);
}
document.addEventListener('DOMContentLoaded',()=>document.querySelectorAll('.fr-pricing:has([data-cost])').forEach(renderRefPrice));
document.addEventListener('input',e=>{const p=e.target.closest('.fr-pricing[data-rates]');if(p)renderRefPrice(p);});
document.addEventListener('input',e=>{if(e.target.matches('[data-industry-search],[data-industry-filter]'))filterIndustries(e.target.closest('.fr-sectors'));});
document.addEventListener('change',e=>{if(e.target.matches('[data-industry-filter]'))filterIndustries(e.target.closest('.fr-sectors'));if(e.target.matches('[data-workflow]'))renderTry(e.target.closest('.fr-try'));});
function filterIndustries(p){
 const q=p.querySelector('[data-industry-search]').value.toLowerCase(), f=p.querySelector('[data-industry-filter]').value;
 p.querySelectorAll('[data-industry-card]').forEach(c=>c.hidden=!(c.textContent.toLowerCase().includes(q)&&(f==='All workflows'||c.dataset.tags.split('|').includes(f))));
}
const tryScripts=[
 ['Maya needs an appointment.','Could I book a visit?','Which day would suit you?','Thursday works.','Appointment requested'],
 ['A caller asks about opening hours.','Are you open on Saturday?','Our reception team is open Monday to Friday.','Thank you.','Opening hours shared'],
 ['A buyer requests a quotation.','Could you quote for 250 components?','What specifications and delivery date do you need?','I can send the specifications.','Quotation enquiry recorded'],
 ['A caller requests a person.','Could I speak to someone?','Let me check whether a colleague is available.','A callback would be fine.','Callback requested'],
 ['Maya changes a booking.','Thursday morning does not work.','Would Thursday at 16:30 work?','Yes, that suits me.','Alternative accepted in this example']
];
function renderTry(p){
 const s=tryScripts[Number(p.querySelector('[data-workflow]').value)], out=p.querySelector('.fr-try-example');
 out.replaceChildren();['h4','p','p','p','p'].forEach((tag,i)=>{const el=document.createElement(tag);el.textContent=(['','Customer: ','Fern: ','Customer: ','Outcome: '][i])+s[i];out.append(el);});
}
document.addEventListener('DOMContentLoaded',()=>document.querySelectorAll('.fr-try').forEach(renderTry));
document.addEventListener('click',e=>{if(e.target.matches('[data-restart]')){const p=e.target.closest('.fr-try');p.querySelector('[data-workflow]').value='0';renderTry(p);}});
document.addEventListener('change',e=>{if(e.target.matches('[data-region-switch]'))location.assign(e.target.value);});
document.addEventListener('DOMContentLoaded',()=>document.querySelectorAll('.fr-recording audio').forEach(audio=>{
 const p=audio.closest('.fr-recording');
 p.querySelectorAll('[data-cue]').forEach(b=>b.addEventListener('click',()=>{audio.currentTime=Number(b.dataset.cue);audio.play().catch(()=>{});}));
 audio.addEventListener('timeupdate',()=>p.querySelectorAll('[data-start]').forEach(el=>el.classList.toggle('fr-speaking',audio.currentTime>=Number(el.dataset.start)&&audio.currentTime<Number(el.dataset.end))));
}));
document.addEventListener('DOMContentLoaded',()=>document.querySelectorAll('.fr-demo form').forEach(form=>{
 const steps=Array.from(form.querySelectorAll('[data-step]'));let current=0;
 const show=n=>{current=n;steps.forEach((s,i)=>s.hidden=i!==n);if(n===2){
   const out=form.querySelector('[data-review]');out.replaceChildren();
   new FormData(form).forEach((v,k)=>{if(['action','region','website','fern_booking_nonce','cf-turnstile-response'].includes(k)||!v)return;const p=document.createElement('p');p.textContent=k.charAt(0).toUpperCase()+k.slice(1)+': '+v;out.append(p);});
 }};
 form.addEventListener('click',e=>{
  if(e.target.matches('[data-next]')){
   const invalid=Array.from(steps[current].querySelectorAll('input,select,textarea')).find(el=>!el.checkValidity());
   if(invalid){invalid.reportValidity();return;}show(Math.min(2,current+1));
  }
  if(e.target.matches('[data-back]'))show(Math.max(0,current-1));
 });show(0);
}));
document.addEventListener('click',e=>{
 const b=e.target.closest('[data-sector-state]');if(!b)return;
 const p=b.closest('.fr-sector-example'), d=JSON.parse(p.dataset.states)[0], i=Number(b.dataset.sectorState), out=p.querySelector('.fr-state-result');
 p.querySelectorAll('[data-sector-state]').forEach(x=>x.setAttribute('aria-pressed',String(x===b)));
 out.replaceChildren();[['h4',i?'Needs a person':'Routine request'],['p',d[i]],['p',i?'Outcome: Team review requested.':'Outcome: Request recorded for team review.']].forEach(([tag,t])=>{const el=document.createElement(tag);el.textContent=t;out.append(el);});
});

document.addEventListener('click',e=>{
 const button=e.target.closest('[data-language-choice]');if(!button)return;
 const root=button.closest('.fr-language-stories'),code=button.dataset.languageChoice;
 root.querySelectorAll('[data-language-choice]').forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
 root.querySelectorAll('[data-language-panel]').forEach(p=>{
  p.querySelectorAll('audio').forEach(a=>a.pause());p.hidden=p.dataset.languagePanel!==code;
 });
});

document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('.fr-integrations').forEach(p=>{
  const data=JSON.parse(p.dataset.destinations);
  const select=key=>{
   const row=data[key];
   if(!Array.isArray(row)||row.length!==3||row.some(v=>typeof v!=='string'))return;
   p.querySelector('[data-dest-record]').textContent=row[0];
   p.querySelector('[data-dest-title]').textContent=row[1];
   p.querySelector('[data-dest-action]').textContent=row[2];
   p.querySelectorAll('[data-destination]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.destination===key)));
  };
  p.querySelectorAll('[data-destination]').forEach(b=>b.onclick=()=>select(b.dataset.destination));
  select(Object.keys(data)[0]);
 });
 document.querySelectorAll('.fr-language-stories[data-languages]').forEach(p=>{
  const langs=JSON.parse(p.dataset.languages), keys={fr:'multilingual',de:'multilingual-german',nl:'multilingual-dutch'};
  const select=code=>{
   if(!langs[code])return;
   const [name,,reply]=langs[code];
   p.querySelector('[data-lang-request]').textContent='Sofia: Could we continue in '+name+'?';
   p.querySelector('[data-lang-response]').textContent='Fern: '+reply;
   p.querySelector('[data-lang-translation]').textContent='English: Of course. Which property would you like to view?';
   p.querySelectorAll('[data-lang]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.lang===code)));
   p.querySelector('.afp-player')?.afpLoad?.(keys[code]);
   const link=p.querySelector('a.fr-inline');if(link){const u=new URL(link.href);u.searchParams.set('language',code);link.href=u.href;}
  };
  p.querySelectorAll('[data-lang]').forEach(b=>b.onclick=()=>select(b.dataset.lang));
  select('fr');
 });
 document.querySelectorAll('.fr-choice[data-type="handover"]').forEach(p=>{
  const holder=p.parentElement.querySelector('.fr-handover-audio');
  const update=i=>{
   if(!holder)return;
   const player=holder.querySelector('.afp-player');
   holder.hidden=i===0;
   if(i===0){player?.querySelector('audio')?.pause();return;}
   player?.afpLoad?.(i===1?'handover':'declined');
  };
  p.querySelectorAll('[data-state]').forEach(b=>b.addEventListener('click',()=>update(Number(b.dataset.state))));
 });
});
document.addEventListener('DOMContentLoaded',()=>document.querySelectorAll('[data-usage]').forEach(p=>{
 const update=()=>{
  const calls=Math.max(0,Math.min(1000000,Number(p.querySelector('[data-usage-calls]').value)||0));
  const seconds=Math.max(1,Math.min(86400,Number(p.querySelector('[data-usage-seconds]').value)||1));
  const interval=Number(p.querySelector('[data-usage-interval]').value);
  const fmt=n=>n.toLocaleString('en-GB',{maximumFractionDigits:1});
  p.querySelector('.fr-usage-result').textContent=fmt(calls*seconds/60)+' conversation minutes · '+fmt(calls*Math.ceil(seconds/interval)*interval/60)+' illustrative billable minutes per month';
 };
 p.addEventListener('input',update);p.addEventListener('change',update);update();
}));
