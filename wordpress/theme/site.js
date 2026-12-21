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
