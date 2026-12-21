import regions from '../config/regions.json';
import agents from '../config/agent-ids.json';
const workflows=regions.workflows;
const random=()=>Array.from(crypto.getRandomValues(new Uint8Array(32)),x=>x.toString(16).padStart(2,'0')).join('');
const json=(data,status=200,headers={})=>Response.json(data,{status,headers:{'Cache-Control':'no-store',...headers}});
const digest=async s=>Array.from(new Uint8Array(await crypto.subtle.digest('SHA-256',new TextEncoder().encode(s))),x=>x.toString(16).padStart(2,'0')).join('');
function cleanBusiness(input){
 const fields={business_name:100,industry:100,business_description:500,conversation_purpose:300,opening_hours:160,opening_greeting:200,approved_information:800,handover_rules:500,frequently_asked_questions:500};
 const out={};for(const [k,max] of Object.entries(fields)){const v=input?.[k]??(k==='frequently_asked_questions'?'':undefined);if(typeof v!=='string'||v.length>max)return null;out[k]=v.trim();}
 return out.business_name&&out.conversation_purpose?out:null;
}
export class VoiceLimits{
 constructor(state,env){this.state=state;this.env=env;}
 async fetch(req){
  const {action,ip,token,limits,config,agent}=await req.json();const now=Date.now();const store=this.state.storage;
  if(action==='getstats'){
   const day=Math.floor(now/86400000),days=[];
   for(let i=0;i<7;i++)days.push({date:new Date((day-i)*86400000).toISOString().slice(0,10),reservations:(await store.get('day:'+(day-i)))||0});
   return json({days});
  }
  if(action==='getconfig')return json((await store.get('config'))||{});
  if(action==='setconfig'){await store.put('config',config);return json({ok:true});}
  if(action==='reserve'){
   return await store.transaction(async tx=>{
    const hour=Math.floor(now/3600000),day=Math.floor(now/86400000),ipKey='ip:'+ip+':'+hour,dayKey='day:'+day,activeKey='active:'+ip;
    const [n=0,total=0,active=0]=await Promise.all([tx.get(ipKey),tx.get(dayKey),tx.get(activeKey)]);
    if((typeof active==='number'?active:active.expires||0)>now||n>=limits.hourly||total>=limits.daily)return json({error:'Demo limit reached. Please try again later.'},429);
    const t=random(),expiry=now+(Number(this.env.SESSION_SECONDS)+30)*1000;
    await tx.put({[ipKey]:n+1,[dayKey]:total+1,[activeKey]:{expires:expiry,token:t},['session:'+t]:{ip,expiry,reviewUntil:now+3600000,created:now,agent,reads:0}});
    if(!(await store.getAlarm()))await store.setAlarm(now+86400000);
    return json({token:t});
   });
  }
  if(action==='getsession'&&typeof token==='string'){
   return await store.transaction(async tx=>{
    const key='session:'+token,s=await tx.get(key);
    if(!s||s.reviewUntil<now||s.reads>=20)return json({error:'Review unavailable'},403);
    s.reads++;await tx.put(key,s);return json(s);
   });
  }
  if((action==='complete'||action==='abort')&&typeof token==='string'){
   await store.transaction(async tx=>{
    const key='session:'+token,s=await tx.get(key);if(!s)return;
    const active=await tx.get('active:'+s.ip);
    if(active?.token===token)await tx.delete('active:'+s.ip);
    if(action==='abort')await tx.delete(key);
   });return json({ok:true});
  }
  return json({error:'Invalid action'},400);
 }
 async alarm(){
  const store=this.state.storage,now=Date.now();
  for(const prefix of ['session:','active:','ip:','day:']){
   const entries=await store.list({prefix});
   for(const [key,value] of entries){
    const expired=prefix==='session:'?(value.reviewUntil||value.expiry)<now:prefix==='active:'?(typeof value==='number'?value:value.expires)<now:prefix==='ip:'?Number(key.split(':').at(-1))<Math.floor(now/3600000)-24:Number(key.split(':').at(-1))<Math.floor(now/86400000)-1;
    if(expired)await store.delete(key);
   }
  }
 }
}
export default {async fetch(request,env){
 const origin=request.headers.get('Origin')||'';
 const allowed=env.ALLOWED_ORIGINS.split(',').map(s=>s.trim());
 const proxy=!!env.WP_PROXY_SECRET&&request.headers.get('X-AnswerFern-Proxy')===env.WP_PROXY_SECRET;
 if(!proxy&&!allowed.includes(origin))return json({error:'Origin not allowed'},403);
 const cors=proxy?{}:{'Access-Control-Allow-Origin':origin,'Vary':'Origin','Access-Control-Allow-Methods':'GET, POST, OPTIONS','Access-Control-Allow-Headers':'Content-Type'};
 if(request.method==='OPTIONS')return new Response(null,{status:204,headers:cors});
 const url=new URL(request.url),path=url.pathname;
 const stub=env.LIMITS.get(env.LIMITS.idFromName('global'));
 const internal=async data=>stub.fetch('https://limits/',{method:'POST',body:JSON.stringify(data)});
 const config={agents:{...agents},voices:{uk:regions.voices.fern_uk,eu:regions.voices.fern_eu},enabled:true,labels:{uk:'Fern — UK',eu:'Fern — International'},workflows:[...workflows],hourly:Number(env.MAX_HOURLY_SESSIONS),daily:Number(env.MAX_DAILY_SESSIONS),...await (await internal({action:'getconfig'})).json()};
 if(path==='/admin/usage'){
  if(!proxy||request.method!=='GET')return json({error:'Forbidden'},403,cors);
  return await internal({action:'getstats'});
 }
 if(path==='/admin/config'){
  if(!proxy)return json({error:'Forbidden'},403,cors);
  if(request.method==='GET')return json(config,200,cors);
  if(request.method!=='POST')return json({error:'Method not allowed'},405,cors);
  let c;try{const raw=await request.text();if(raw.length>5000)throw Error();c=JSON.parse(raw);}catch{return json({error:'Invalid configuration'},400,cors);}
  if(!['uk','eu'].every(r=>/^agent_[a-zA-Z0-9]{8,80}$/.test(c.agents?.[r]||'')&&/^[a-zA-Z0-9]{12,80}$/.test(c.voices?.[r]||'')&&typeof c.labels?.[r]==='string'&&c.labels[r].length>0&&c.labels[r].length<=80)
    ||typeof c.enabled!=='boolean'||!Array.isArray(c.workflows)||!c.workflows.length||!c.workflows.every(w=>workflows.includes(w))
    ||!Number.isInteger(c.hourly)||c.hourly<1||c.hourly>10||!Number.isInteger(c.daily)||c.daily<1||c.daily>100)return json({error:'Invalid configuration'},400,cors);
  await internal({action:'setconfig',config:c});return json({ok:true},200,cors);
 }

 if(request.method==='GET'&&path==='/options')return json({enabled:config.enabled,workflows:config.workflows,languages:regions.languages,voices:['uk','eu'].map(id=>({id,label:config.labels[id]}))},200,cors);
 if(request.method!=='POST'||!['/session','/review'].includes(path))return json({error:'Not found'},404,cors);
 if(Number(request.headers.get('content-length')||0)>5000)return json({error:'Request too large'},413,cors);
 let body;try{const raw=await request.text();if(raw.length>5000)throw Error();body=JSON.parse(raw);}catch{return json({error:'Invalid request'},400,cors);}
 if(path==='/review'){
   if(!/^[a-f0-9]{64}$/.test(body.token||'')||!/^conv_[a-zA-Z0-9]{8,100}$/.test(body.conversationId||''))return json({error:'Invalid review'},400,cors);
   const stored=await internal({action:'getsession',token:body.token});if(!stored.ok)return json({error:'Review unavailable'},403,cors);
   const session=await stored.json();
   try{
    const response=await fetch('https://api.elevenlabs.io/v1/convai/conversations/'+encodeURIComponent(body.conversationId),{headers:{'xi-api-key':env.ELEVENLABS_API_KEY}});
    if(!response.ok)throw Error();
    const data=await response.json(),vars=data.conversation_initiation_client_data?.dynamic_variables;
    if(data.agent_id!==session.agent||vars?.session_nonce!==body.token)return json({error:'Review unavailable'},403,cors);
    if(!['done','failed'].includes(data.status))return json({pending:true},200,cors);
    await internal({action:'complete',token:body.token});
    const turns=(data.transcript||[]).filter(t=>['user','agent'].includes(t.role)&&typeof t.message==='string').map(t=>({role:t.role,message:t.message}));
    const user=turns.filter(t=>t.role==='user');
    const extracted=data.analysis?.data_collection_results||{};
    const fields={};for(const key of ['customer_request','information_collected','conversation_outcome','human_involvement','next_action']){
     const value=extracted[key]?.value;fields[key]=typeof value==='string'?value:null;
    }
    return json({pending:false,duration:data.metadata?.call_duration_secs??null,transcript:turns,request:user[0]?.message||null,fields,summary:data.analysis?.transcript_summary||null},200,cors);
   }catch{return json({pending:true},200,cors);}
 }
 if(!config.enabled)return json({error:'service_unavailable'},503,cors);
 const {region,workflow,language='en',voice=region}=body;
 if(!['uk','eu'].includes(region)||!config.workflows.includes(workflow)||!regions.languages.includes(language)||!['uk','eu'].includes(voice))return json({error:'Invalid configuration'},400,cors);
 const business=workflow==='custom'?cleanBusiness(body.business):body.business?cleanBusiness(body.business):null;
 if((workflow==='custom'||body.business)&&!business)return json({error:'Invalid business information'},400,cors);
 const ip=proxy?request.headers.get('X-AnswerFern-Visitor'):request.headers.get('CF-Connecting-IP');
 if(!ip||!env.ELEVENLABS_API_KEY)return json({error:'Voice service unavailable'},503,cors);
 const hash=await digest(env.ELEVENLABS_API_KEY+':'+ip);
 const reservation=await internal({action:'reserve',ip:hash,agent:config.agents[region],limits:{hourly:config.hourly,daily:config.daily}});const reserved=await reservation.json();
 if(!reservation.ok)return json(reserved,reservation.status,cors);
 try{
  const response=await fetch('https://api.elevenlabs.io/v1/convai/conversation/get-signed-url?agent_id='+encodeURIComponent(config.agents[region]),{headers:{'xi-api-key':env.ELEVENLABS_API_KEY}});
  if(!response.ok)throw Error('upstream');
  const data=await response.json();if(!data.signed_url)throw Error('upstream');
  const greetings={
   appointment:region==='uk'?'Good morning, thank you for calling Alder Dental. This is Fern. How can I help you?':'Hello, thank you for calling Alder Dental. This is Fern. How can I help you today?',
   support:"Hello, you've reached Westbrook Customer Services. This is Fern. What can I help you with?",
   sales:'Good morning, thank you for calling Westbrook Components. This is Fern. Are you enquiring about a new order?',
   outbound:'Hello. This is Fern calling on behalf of Westbrook Home Services about your recent enquiry. Is now a convenient time to speak?',
   handover:'Hello, thank you for calling Westbrook Home Services. This is Fern. How can I help?',
   multilingual:'Hello, thank you for calling Westbrook Property. This is Fern. How can I help you?'
  };
  const translated={fr:'Bonjour, vous êtes en ligne avec Fern. Comment puis-je vous aider ?',de:'Guten Tag, hier ist Fern. Wie kann ich Ihnen helfen?',nl:'Hallo, u spreekt met Fern. Hoe kan ik u helpen?'};
  const greeting=workflow==='custom'?business.opening_greeting:(translated[language]||greetings[workflow]);
  return json({signedUrl:data.signed_url,token:reserved.token,seconds:Number(env.SESSION_SECONDS),dynamicVariables:{workflow_context:JSON.stringify({workflow,business}),preferred_language:language,region,session_nonce:reserved.token,opening_greeting:greeting||'Hello, this is Fern. How can I help?'},voiceId:config.voices[voice],language},200,cors);
 }catch{await internal({action:'abort',token:reserved.token});return json({error:"We couldn't connect to Fern. Please try again."},502,cors);}
}};
