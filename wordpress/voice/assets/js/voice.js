import {Conversation} from '@elevenlabs/client';
const $=(p,s)=>p.querySelector(s), all=(p,s)=>Array.from(p.querySelectorAll(s));
let active=null;
function renderAudio(){
 all(document,'[data-recording-select]').forEach(sel=>{
  const root=sel.closest('.afv-recordings');
  sel.addEventListener('change',()=>{
   all(root,'audio').forEach(a=>a.pause());
   all(root,'[data-recording]').forEach(s=>s.hidden=s.dataset.recording!==sel.value);
   const link=$(root,'[data-try-link]');const w=({outbound:'outbound',declined:'handover','multilingual-german':'multilingual','multilingual-dutch':'multilingual'})[sel.value]||sel.value;
   const lang=({'multilingual-german':'de','multilingual-dutch':'nl'})[sel.value]||'en';link.href=link.href.split('?')[0]+'?workflow='+w+'&language='+lang+'#speak-fern';
  });
 });
 all(document,'.afv-player').forEach(p=>{
  const audio=$(p,'audio'), duration=$(p,'.afv-duration');
  const fmt=n=>Math.floor(n/60)+':'+String(Math.floor(n%60)).padStart(2,'0');
  const update=()=>{
   duration.textContent=fmt(audio.currentTime)+' / '+fmt(Number.isFinite(audio.duration)?audio.duration:0);
   all(p,'[data-start]').forEach(t=>t.classList.toggle('afv-speaking',audio.currentTime>=Number(t.dataset.start)&&audio.currentTime<Number(t.dataset.end)));
  };
  ['timeupdate','loadedmetadata','ended','seeked'].forEach(e=>audio.addEventListener(e,update));
  all(p,'[data-time]').forEach(b=>b.onclick=()=>{audio.currentTime=Number(b.dataset.time);audio.play().catch(()=>{});});
  $(p,'[data-restart-audio]').onclick=()=>{audio.currentTime=0;audio.play().catch(()=>{});};update();
 });
}
function addText(root,tag,text){const el=document.createElement(tag);el.textContent=text;root.append(el);return el;}
async function post(base,path,body){
 const res=await fetch(base+'/'+path,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body),credentials:'same-origin'});
 const data=await res.json();if(!res.ok)throw Error(res.status===429?'limit':res.status===503?'unavailable':'connection');return data;
}
function initTrial(p){
 const start=$(p,'[data-start]'),end=$(p,'[data-end]'),mute=$(p,'[data-mute]'),status=$(p,'.afv-status'),review=$(p,'[data-review]'),transcript=$(p,'.afv-transcript');
 const select=$(p,'[data-workflow-select]'),builder=$(p,'[data-builder]'),base=p.dataset.api;
 fetch(base+'/options',{credentials:'same-origin'}).then(r=>r.ok?r.json():null).then(o=>{
  if(!o)return;
  if(o.enabled===false){start.disabled=true;statusText('Live conversations are temporarily unavailable. You can still listen to recorded examples.');}
  Array.from(select.options).forEach(opt=>{if(!o.workflows.includes(opt.value))opt.remove();});
  const voices=$(p,'[data-voice-select]');o.voices.forEach(v=>{const opt=Array.from(voices.options).find(x=>x.value===v.id);if(opt)opt.textContent=v.label;});
  toggleBuilder();
 }).catch(()=>{});

 let session=null,token=null,conversationId=null,timer=null,started=0,muted=false,turns=[],ending=false,workflow='';
 const statusText=t=>status.textContent=t;
 const controls=on=>{start.hidden=on;end.hidden=!on;mute.hidden=!on;select.disabled=on;};
 const fields=()=>Object.fromEntries(all(p,'[data-business]').map(el=>[el.dataset.business,el.value.trim()]));
 const toggleBuilder=()=>{builder.hidden=select.value!=='custom';};
 const params=new URLSearchParams(location.search);
 if(p.closest('#speak-fern')){const w=params.get('workflow');if(w&&Array.from(select.options).some(o=>o.value===w))select.value=w;
 const lang=params.get('language');if(lang&&Array.from($(p,'[data-language]').options).some(o=>o.value===lang))$(p,'[data-language]').value=lang;}
 select.onchange=toggleBuilder;toggleBuilder();
 const saved=sessionStorage.getItem('answerfern-lab');
 if(saved&&p.dataset.workflow==='custom'){
  try{const v=JSON.parse(saved);all(p,'[data-business]').forEach(el=>{if(Object.hasOwn(v,el.dataset.business))el.value=v[el.dataset.business];});}catch{}
  sessionStorage.removeItem('answerfern-lab');
 }
 const configPreview=$(p,'[data-config-preview]');
 const updateConfigPreview=()=>{if(configPreview){const f=fields();configPreview.textContent=[f.business_name,f.opening_greeting,f.opening_hours,f.handover_rules].filter(Boolean).join(' ');}};
 all(p,'[data-business]').forEach(el=>el.addEventListener('input',updateConfigPreview));updateConfigPreview();
 $(p,'[data-reset]').onclick=()=>{all(p,'[data-business]').forEach(el=>el.value=el.defaultValue);updateConfigPreview();};
 const voiceSelect=$(p,'[data-voice-select]'), voiceDescription=$(p,'[data-voice-description]');
 const describeVoice=()=>{if(voiceDescription)voiceDescription.textContent=voiceSelect.value==='uk'?'A natural British English voice.':'A clear international English voice.';};
 voiceSelect.addEventListener('change',describeVoice);describeVoice();
 const test=$(p,'[data-test-agent]');if(test)test.onclick=()=>start.click();
 const preview=$(p,'[data-preview-voice]');
 preview.onclick=()=>{
  const sample=$(p,'[data-voice-preview="'+$(p,'[data-voice-select]').value+'"]');
  const url=sample?.src;
  if(!url){statusText('Voice preview is awaiting recording approval.');return;}
  const audio=new Audio(url);audio.play().catch(()=>statusText('Voice preview is unavailable.'));
 };
 function showReview(){
  review.hidden=false;review.replaceChildren();
  addText(review,'h3',"Here's what happened during your call.");
  addText(review,'p','Review the conversation, the information collected and the next action identified.');
  const user=turns.filter(t=>t.role==='user').map(t=>t.message);
  const last=user.at(-1)||'Not captured';
  const handover=user.some(t=>/human|person|reception|callback|call me back/i.test(t));
  for(const [k,v] of Object.entries({'Conversation duration':Math.max(0,Math.round((Date.now()-started)/1000))+' seconds','Selected workflow':workflow,'Customer request':user[0]||'Not captured','Information collected':'Not captured','Conversation outcome':'Not captured','Human involvement':handover?'Requested in conversation':'Not captured','Next action':handover?'Review the request for human assistance.':'Not captured'})) {const row=addText(review,'p',k+': '+v);row.dataset.reviewField=k;}
  if(turns.length){addText(review,'h4','Conversation transcript');turns.forEach(t=>addText(review,'p',(t.role==='agent'?'Fern':'You')+': '+t.message));}
  const actions=addText(review,'div','');actions.className='afv-actions';
  for(const label of ['Try another conversation','Test my business']){
   const b=addText(actions,'button',label);b.type='button';b.onclick=()=>{if(label==='Test my business'){select.value='custom';toggleBuilder();}review.hidden=true;start.focus();};
  }
  const r=p.dataset.region;const a=addText(actions,'a','Book a call');a.href='/'+r+'/book-call/';
 }
 async function finish(){
  if(ending)return;ending=true;clearInterval(timer);
  const s=session;session=null;const reviewToken=token,reviewId=conversationId;
  if(s){try{await s.endSession();}catch{}}
  token=null;
  if(active===p)active=null;controls(false);statusText('Your conversation has ended.');p.classList.remove('afv-live');
  ending=false;
  if(started){
   showReview();
   if(reviewToken&&reviewId){
    const line=addText(review,'p','Preparing your call summary...');
    for(let i=0;i<8;i++){
     try{
      const result=await post(base,'review',{token:reviewToken,conversationId:reviewId});
      if(!result.pending){
       line.textContent=result.summary?'Call summary: '+result.summary:'Call summary: Not captured';
       const values={'Conversation duration':result.duration===null?'Not captured':result.duration+' seconds','Customer request':result.fields?.customer_request||result.request||'Not captured','Information collected':result.fields?.information_collected||'Not captured','Conversation outcome':result.fields?.conversation_outcome||'Not captured','Human involvement':result.fields?.human_involvement||'Not captured','Next action':result.fields?.next_action||'Not captured'};
       all(review,'[data-review-field]').forEach(el=>{const k=el.dataset.reviewField;if(k in values)el.textContent=k+': '+values[k];});
       return;
      }
     }catch{line.textContent='Call summary: Not captured';return;}
     await new Promise(resolve=>setTimeout(resolve,2500));
    }
    line.textContent='Preparing your call summary...';
   }
  }ending=false;
 }
 end.onclick=finish;
 mute.onclick=()=>{if(!session)return;muted=!muted;session.setMicMuted(muted);mute.textContent=muted?'Unmute microphone':'Mute microphone';statusText(muted?'Your microphone is muted.':'Fern is listening.');};
 start.onclick=async()=>{
  if(active)return;active=p;start.disabled=true;review.hidden=true;transcript.replaceChildren();turns=[];started=0;conversationId=null;muted=false;mute.textContent='Mute microphone';workflow=select.value;
  try{
   if(!navigator.mediaDevices?.getUserMedia)throw Error('mic');
   let stream;try{stream=await navigator.mediaDevices.getUserMedia({audio:true});}catch{throw Error('mic');}
   stream.getTracks().forEach(t=>t.stop());
   statusText('Connecting to Fern...');
   const cfg=await post(base,'session',{region:p.dataset.region,workflow,voice:$(p,'[data-voice-select]').value,language:$(p,'[data-language]').value,...(workflow==='custom'?{business:fields()}: {})});
   token=cfg.token;
   session=await Conversation.startSession({
    signedUrl:cfg.signedUrl,dynamicVariables:cfg.dynamicVariables,
    overrides:{tts:{voiceId:cfg.voiceId},agent:{language:cfg.language}},
    onConnect:({conversationId:id})=>{conversationId=id;started=Date.now();statusText('Fern is ready. You can start speaking.');controls(true);p.classList.add('afv-live');},
    onInterruption:()=>{p.dataset.interrupted='true';},
    onModeChange:({mode})=>{statusText(mode==='speaking'?'Fern is speaking.':muted?'Your microphone is muted.':'Fern is listening.');p.classList.toggle('afv-speaking-mode',mode==='speaking');},
    onMessage:t=>{if(!t.message)return;turns.push(t);addText(transcript,'p',(t.role==='agent'?'Fern':'You')+': '+t.message);if(t.role==='user')statusText('Fern is preparing a response.');},
    onDisconnect:()=>{if(!ending)finish();},
    onError:()=>{statusText("We couldn't connect to Fern. Please try again.");}
   });
   controls(true);timer=setInterval(()=>{if(started&&Date.now()-started>=cfg.seconds*1000)finish();},1000);
  }catch(e){
   token=null;
   active=null;controls(false);statusText(e.message==='mic'?'Allow microphone access in your browser to start a voice conversation.':e.message==='limit'?"You've reached the demonstration limit. Please try again later.":e.message==='unavailable'?'Live conversations are temporarily unavailable. You can still listen to recorded examples.':"We couldn't connect to Fern. Please try again.");
  }finally{start.disabled=false;}
 };
}
document.addEventListener('DOMContentLoaded',()=>{
 renderAudio();all(document,'[data-af-voice]').forEach(initTrial);
 all(document,'.afv-lab-link').forEach(link=>$(link,'a').addEventListener('click',()=>{
  const lab=link.closest('.fj-section')?.querySelector('.fr-lab');if(!lab)return;
  sessionStorage.setItem('answerfern-lab',JSON.stringify({business_name:'Westbrook Customer Services',industry:'Customer support',business_description:'Customer service collection desk.',conversation_purpose:'Answer collection desk questions.',handover_rules:'Refer exceptions to the customer service team.',opening_greeting:$(lab,'[data-greeting]').value,opening_hours:$(lab,'[data-hours]').value,approved_information:$(lab,'[data-hours]').value}));
 }));
});
