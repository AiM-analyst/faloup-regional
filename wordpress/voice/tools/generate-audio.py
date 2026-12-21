"""Generate local review audio once. Publish only after verifying commercial rights."""
import json,base64,os,subprocess,urllib.request
from pathlib import Path
import importlib.util
spec=importlib.util.spec_from_file_location('provision',Path(__file__).with_name('provision.py'));mod=importlib.util.module_from_spec(spec);spec.loader.exec_module(mod)
root=mod.ROOT; out=Path(os.environ.get('ANSWERFER_VOICE_MEDIA_DIR',str(Path.home()/'.local/share/answerfern-voice-drafts')));out.mkdir(parents=True,exist_ok=True);out.chmod(0o700)
voices=json.loads((root/'config/regions.json').read_text())['voices']
scenarios=json.loads((root/'config/scenarios.json').read_text())
manifest={}
for key,s in scenarios.items():
 file=out/s['file']; meta=out/(s['file']+'.json')
 if file.exists() and meta.exists():manifest[key]=json.loads(meta.read_text());continue
 region=s['region'] if s['region'] in ['uk','eu'] else 'uk'
 turns=s['turns']; inputs=[{'text':t['text'],'voice_id':voices['fern_'+region] if t['speaker']=='Fern' else voices[t['speaker']]} for t in turns]
 result=mod.api('/v1/text-to-dialogue/with-timestamps?output_format=mp3_44100_128',{'inputs':inputs,'model_id':'eleven_v3'})
 file.write_bytes(base64.b64decode(result['audio_base64']))
 segments=result.get('voice_segments',[])
 if not segments:raise RuntimeError('No timing segments returned for '+key)
 timed=[]
 for i,t in enumerate(turns):
  matching=[v for v in segments if v.get('dialogue_input_index')==i]
  if not matching:raise RuntimeError('Missing timing for '+key+' turn '+str(i))
  timed.append({**t,'voice_id':inputs[i]['voice_id'],'start':min(v['start_time_seconds'] for v in matching),'end':max(v['end_time_seconds'] for v in matching)})
 try:duration=float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','default=noprint_wrappers=1:nokey=1',str(file)]))
 except (FileNotFoundError,subprocess.CalledProcessError):duration=max(t['end'] for t in timed)
 data={k:v for k,v in s.items() if k!='turns'};data.update(duration=duration,turns=timed)
 meta.write_text(json.dumps(data,ensure_ascii=False,indent=2));manifest[key]=data
 print(key,round(duration,1),'seconds',flush=True)
for r in ['uk','eu']:
 file=out/('fern-preview-'+r+'.mp3')
 if file.exists():continue
 req=urllib.request.Request('https://api.elevenlabs.io/v1/text-to-speech/'+voices['fern_'+r],data=json.dumps({'text':'Hello, thank you for calling. This is Fern. How can I help you today?','model_id':'eleven_multilingual_v2'}).encode(),headers={'xi-api-key':mod.key(),'Content-Type':'application/json','Accept':'audio/mpeg'})
 with urllib.request.urlopen(req,timeout=90) as res:file.write_bytes(res.read())
(out/'manifest.json').write_text(json.dumps(manifest,ensure_ascii=False,indent=2))
print('Local drafts:',out)
