"""Inspect or apply the versioned Answer Fern agent settings. No changes without --apply."""
import argparse, json, urllib.request
from pathlib import Path
from provision import key

root=Path(__file__).resolve().parent
parser=argparse.ArgumentParser()
parser.add_argument('--apply',action='store_true')
args=parser.parse_args()
ids=json.loads((root.parent/'config/agent-ids.json').read_text())
settings=json.loads((root/'agent-settings.json').read_text())
for region,agent_id in ids.items():
 if not agent_id.startswith('agent_'):raise SystemExit('Invalid agent ID')
 print(region,agent_id,'apply' if args.apply else 'dry run')
 if args.apply:
  req=urllib.request.Request('https://api.elevenlabs.io/v1/convai/agents/'+agent_id,
      data=json.dumps(settings[region]).encode(),method='PATCH',
      headers={'xi-api-key':key(),'Content-Type':'application/json'})
  with urllib.request.urlopen(req,timeout=60) as response:response.read()
