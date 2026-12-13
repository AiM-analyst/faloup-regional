"""Generate publishable booking audio with two ElevenLabs voices per market."""

import argparse
import base64
import json
import os
from pathlib import Path
from urllib.error import HTTPError
from urllib.request import Request, urlopen

from demo_audio import MARKET_DEMOS, MOMENT_INPUTS, SOURCE, dialogue

API = "https://api.elevenlabs.io"
ROOT = Path(__file__).resolve().parent


def api_key():
    key = os.getenv("ELEVENLABS_API_KEY")
    if key:
        return key
    settings = ROOT / ".env"
    if settings.is_file():
        for line in settings.read_text().splitlines():
            if line.startswith("ELEVENLABS_API_KEY="):
                return line.split("=", 1)[1].strip().strip("\"'")
    raise SystemExit("Set ELEVENLABS_API_KEY before generating audio.")


def api(path, data=None):
    request = Request(API + path, headers={"xi-api-key": api_key(), "Content-Type": "application/json"},
                      data=None if data is None else json.dumps(data).encode())
    try:
        with urlopen(request, timeout=95) as response:
            return json.load(response)
    except HTTPError as error:
        try:
            detail = json.load(error).get("detail", {})
            status = detail.get("status", "") if isinstance(detail, dict) else ""
        except (AttributeError, ValueError):
            status = ""
        raise SystemExit(f"ElevenLabs returned HTTP {error.code} ({status or 'request failed'}).") from None


def generate(market, agent, caller):
    lines = dialogue(market)
    if len(lines) <= max(MOMENT_INPUTS):
        raise SystemExit("The booking transcript is incomplete.")
    result = api("/v1/text-to-dialogue/with-timestamps?output_format=mp3_44100_128", {
        "inputs": [{"text": text, "voice_id": agent if role == "Agent" else caller} for role, text in lines],
        "model_id": "eleven_v3", "language_code": "en",
    })
    times = {}
    for segment in result["voice_segments"]:
        times.setdefault(segment["dialogue_input_index"], segment["start_time_seconds"])
    moments = [times[index] for index in MOMENT_INPUTS]
    audio = base64.b64decode(result["audio_base64"], validate=True)
    if len(audio) < 1000 or moments != sorted(moments):
        raise SystemExit("ElevenLabs returned incomplete audio or timing.")
    assets = SOURCE / "public" / "assets"
    (assets / f"booking-{market}.mp3").write_bytes(audio)
    (assets / f"booking-{market}.json").write_text(json.dumps(moments) + "\n")
    print(f"Generated the {market.upper()} booking recording and three seek points.")


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("market", choices=MARKET_DEMOS)
    parser.add_argument("--agent", required=True, help="ElevenLabs preset or licensed agent voice ID")
    parser.add_argument("--caller", required=True, help="ElevenLabs preset or licensed caller voice ID")
    options = parser.parse_args()
    if options.agent == options.caller:
        parser.error("Choose two distinct voices.")
    generate(options.market, options.agent, options.caller)
