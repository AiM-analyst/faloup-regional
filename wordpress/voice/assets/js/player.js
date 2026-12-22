(() => {
 const time = n => Math.floor((n || 0)/60)+':'+String(Math.floor((n || 0)%60)).padStart(2,'0');
 document.querySelectorAll('.afp-player').forEach(root=>{
  const records=JSON.parse(root.dataset.records), q=s=>root.querySelector(s), audio=q('audio');
  let key=Object.keys(records)[0], record;
  const text=(sel,value)=>q(sel).textContent=value;
  const make=(tag,txt)=>{const el=document.createElement(tag);el.textContent=txt;return el;};
  function update(){
   const duration=Number.isFinite(audio.duration)?audio.duration:0;
   q('[data-afp-seek]').max=duration||record.duration||100;
   q('[data-afp-seek]').value=audio.currentTime||0;
   text('[data-afp-time]',time(audio.currentTime)+' / '+time(duration||record.duration));
   text('[data-afp-play]',audio.paused?'Play':'Pause');
   q('[data-afp-play]').setAttribute('aria-label',audio.paused?'Play recording':'Pause recording');
   const turn=record.turns.find(t=>audio.currentTime>=t.start&&audio.currentTime<t.end)||record.turns[0];
   text('[data-afp-excerpt]',turn.speaker+': '+turn.text);
  }
  function load(next){
   if(!records[next])return;
   audio.pause();key=next;record=records[key];audio.src=record.url;
   text('[data-afp-title]',record.title);text('[data-afp-context]',record.customer+' · '+record.industry);
   text('[data-afp-outcome]','Outcome: '+record.outcome.replace(/ — /g, ' · '));
   const chapters=q('[data-afp-chapters]');chapters.replaceChildren();
   record.chapters.forEach((label,i)=>{
    const btn=make('button',label);btn.type='button';
    btn.onclick=()=>{audio.currentTime=record.turns[record.indices[i]].start;audio.play().catch(()=>{});};
    chapters.append(btn);
   });
   const transcript=q('[data-afp-transcript]');transcript.replaceChildren();
   record.turns.forEach(t=>transcript.append(make('p',t.speaker+': '+t.text)));
   q('details').open=false;update();
  }
  q('[data-afp-play]').onclick=()=>audio.paused?audio.play().catch(()=>{}):audio.pause();
  q('[data-afp-restart]').onclick=()=>{audio.currentTime=0;audio.play().catch(()=>{});};
  q('[data-afp-seek]').oninput=e=>{audio.currentTime=Number(e.target.value);update();};
  q('[data-afp-volume]').oninput=e=>audio.volume=Number(e.target.value);
  if(q('[data-afp-select]'))q('[data-afp-select]').onchange=e=>load(e.target.value);
  ['timeupdate','loadedmetadata','play','pause','ended','seeked'].forEach(e=>audio.addEventListener(e,update));
  root.afpLoad=load;
  load(key);
 });
})();
