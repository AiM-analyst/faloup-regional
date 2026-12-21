# Answer Fern voice experience delivery

## Live review links

- [UK home](https://answerfern-review.faloup-regional.pages.dev/uk/)
- [EU home](https://answerfern-review.faloup-regional.pages.dev/eu/)
- [UK voice experience](https://answerfern-review.faloup-regional.pages.dev/uk/try-fern/)
- [EU voice experience](https://answerfern-review.faloup-regional.pages.dev/eu/try-fern/)

The review is a static Cloudflare Pages export connected to a separate voice Worker. WordPress and Elementor remain the authoring environment. The review is marked noindex. The canonical review alias is the allowed voice origin. Immutable deployment URLs and additional domains need to be explicitly added to the Worker allowlist before live voice will work there.

## What changed

The existing WordPress theme, regional content, industry pages and design remain in place. The home page now offers recorded conversations and live voice, while the Try Fern page contains the live session, recordings, custom business builder and existing guided practice. Recording selection changes the linked live workflow. The player includes timed transcript highlighting, restart and chapter controls. Live sessions provide microphone permission, mute, end, transcript and a post-call summary. Missing analysis fields are shown as not captured.

The scenarios are fictional. No real appointments, calls, transfers, emails, orders or payments are created. The business builder supplies a greeting, business details, opening hours, approved answers and handover rules as untrusted session data.

## ElevenLabs discovery and configuration

No connected ElevenLabs Codex plugin was available in the tool inventory or plugin search. The official API and `@elevenlabs/client` SDK were used. Voice listing, speech and multi-speaker generation, agent creation and updates, signed sessions and conversation retrieval were exercised. The supplied key could access these endpoints but could not read subscription details or credit balance. The user confirmed a paid plan was active when recordings were generated. Confirm current available credits and billing in the ElevenLabs dashboard.

| Region | Agent | Voice |
| --- | --- | --- |
| UK | `agent_1001mac4kseqf61awmsdkhje3av5` | Alice, British English, `Xb7hH8MSUJpSbSDYk0k2` |
| EU | `agent_2001mac4kvd9eby98fc7aw1tzype` | Sarah, international English, `EXAVITQu4vr4xnSDxMaL` |

These are premade voices. Customer assignments are Maya `pFZP5JQG7iQjIQuC4Bku`, James `onwK4e9ZLuTAKqWW03F9`, Emily `hpp4J3VqNfWAUOO0d1Us`, Oliver `JBFqnCBsd6RMkjVDRZzb`, Sofia `cgSgspJ2msm6clMCkdW9`, Daniel `CwhRBWXzGAHq8TQ4Fs17`. No identifiable voice was cloned.

Both agents support appointment, customer support, sales, outbound follow-up, human handover, multilingual property and custom business workflows. English, French, German and Dutch are configured, with language presets and the language-detection system tool. The multilingual TTS model is configured. The agents use dynamic workflow data and a session nonce, with a 180-second maximum. Five post-call data fields capture request, information, outcome, human involvement and next action.

## Audio inventory

The 18 multi-speaker conversations total 532.64 seconds. Two additional voice previews use the same short greeting. All files are generated once and reused. Transcript timing comes from the dialogue generation response and durations from the audio files. The media library contains the generated files.

| Recording | Seconds |
| --- | ---: |
| appointment-uk | 33.04 |
| appointment-eu | 30.80 |
| support | 33.04 |
| handover | 40.88 |
| sales | 45.76 |
| outbound | 32.56 |
| multilingual | 20.64 |
| declined | 16.80 |
| support-eu | 31.28 |
| handover-eu | 39.20 |
| multilingual-german | 23.84 |
| multilingual-dutch | 25.04 |
| sales-eu | 42.88 |
| outbound-eu | 30.32 |
| multilingual-eu | 20.16 |
| declined-eu | 17.20 |
| multilingual-german-eu | 23.76 |
| multilingual-dutch-eu | 25.44 |

The central inventory is `wordpress/voice/config/audio-manifest.json`. Recordings and previews are in `wordpress/voice/assets/audio/`. Speaker identities and timings are in the manifest. Browser playback was checked for every distinct URL on both regional pages. Generation timestamps provide alignment; a full human listening review of every word remains advisable before a public launch.

## WordPress and editing

The new Answer Fern Voice Experience plugin is in `wordpress/voice/`, with an installable archive at `wordpress/build/answerfern-voice.zip`. It adds settings under Settings → Answer Fern Voice for connection diagnostics, voice and agent IDs, enabled workflows, limits and editable transcript timing. The commercial-rights confirmation controls public recording display. The local environment permits previewing recordings; on a hosted installation explicitly confirm rights in settings.

Elementor Shortcode widgets can use the following

- `[answerfern_audio scenario="appointment" region="uk"]`
- `[answerfern_voice_trial scenario="appointment" region="uk"]`
- `[answerfern_agent_builder region="eu"]`
- `[answerfern_voice_selector region="uk"]`
- `[answerfern_recordings region="eu"]`
- `[answerfern_try region="uk"]`
- `[answerfern_conversation_review]` displays a note explaining the review appears after a live call.

The plugin is separate from the theme. The regional homepage and Try Fern Elementor content is updated through `seed-voice.php`. The Compose file mounts the plugin and seed script into the existing WordPress and MariaDB setup. The WordPress CLI container shares these mounts. The source is editable in Elementor. A database backup was made after the initial integration, not before it. The earlier Git revision is `57e8242`. The SQL backup is kept outside the repository under the local private backup directory.

## Deployment and security

The WordPress REST proxy and static review frontend both use the Cloudflare Worker at `answerfern-voice-api.abdullah-iyandamusa-c8a.workers.dev`. The Worker alone requests signed ElevenLabs URLs using its secret. The WordPress proxy authenticates to the Worker with a separate secret. The browser receives a signed session URL and a random review token. The review endpoint verifies the conversation agent and session nonce with ElevenLabs before returning transcript and analysis. WordPress settings require administrator capability and nonces.

A Durable Object enforces three sessions per IP per hour, one active session per IP and 30 reservations per day globally. Sessions expire after 180 seconds on the agent. The active reservation is released after verified completion or expires automatically. The daily cap bounds session count, not the exact bill. Origin checks and rate limits reduce abuse but are not a bot challenge, and origin headers can be forged. For a wider launch, add a challenge such as Turnstile and monitor usage and shared-IP effects.

No permanent key is included in the exported site or plugin archive. The public export was scanned against the configured local key and proxy secret with zero matches. Keep secrets in the Worker secret store and the hosting environment. The example environment file contains empty credential fields. The Worker allowlist currently includes the canonical review alias and local development origins.

New calls on both agents have audio saving disabled and conversation retention set to seven days. Audio is still transmitted to ElevenLabs for real-time processing and transcription. These settings were applied prospectively, so earlier synthetic test calls may retain audio under the earlier settings. The disclosure on the voice panel describes the current settings. No claim is made about processing location. Legal review should confirm retention, processor terms, notices and the production data flow before launch.

## Verification

- Docker WordPress and Elementor remained active. PHP syntax checks passed.
- Local UK and EU interactive regression checks passed, including pricing, industries, guided interactions, navigation and responsive menu widths of 390, 768 and 1024 pixels.
- Public UK and EU Chrome sessions connected over HTTPS and exchanged audio with a synthetic microphone input. Mute, unmute, end and review screens worked without browser errors.
- A local custom-business test returned the supplied Northbridge greeting and used the provided opening hours. Its post-call review displayed the actual request and collected information.
- A local French session returned a French greeting and response to a French question.
- A verified Worker review returned three transcript turns, four populated analysis fields and the call duration. Uncaptured fields remain explicit.
- Public recording playback was verified for 11 distinct URLs per region, including shared previews. Timestamp controls were present and usable.
- Rate limits returned the expected limit message. Invalid origins and unauthenticated admin access were denied. A subsequent German live test was blocked by the hourly limit.
- Mobile layout was checked using Chromium emulation. Real iPhone Safari, German and Dutch live speech, interruption behaviour across multiple scenarios, and all possible browser permission states still need device testing. German and Dutch recorded examples are available.
- The review deployment contains 99 regional pages. Static previews cannot provide WordPress administration or publish edits directly. Re-export and deploy after editing WordPress.

## Usage and costs

The generated dialogue contains approximately 7,732 scripted characters, plus the two preview greetings. ElevenLabs generation billing depends on model and plan. Live sessions are charged according to connected duration and model usage. At the configured maximum, 30 sessions can use up to 90 connected minutes per day or 2,700 minutes over 30 days. At the published standard additional-minute rate of US$0.08, that is up to US$7.20 per day or US$216 per 30 days before separate LLM costs, taxes, included quota, discounts or burst pricing. No telephony provider is connected. Actual usage and charges must be checked in the account dashboard.

Sources include [ElevenAgents pricing](https://elevenlabs.io/pricing/agents), [cost guidance](https://elevenlabs.io/docs/help-center/product/eleven-agents/how-much-does-eleven-agents-cost), [language configuration](https://elevenlabs.io/docs/eleven-agents/customization/voice/customization/language), [language detection](https://elevenlabs.io/docs/eleven-agents/customization/tools/system-tools/language-detection), and [retention controls](https://elevenlabs.io/docs/eleven-agents/customization/privacy/retention).

## Handover and remaining work

1. Install the theme and voice plugin archives on the intended PHP and database WordPress host. Import the content bundle and media using the existing seed process. Configure Elementor and the host environment secrets securely. Never place keys in Elementor or Git.
2. Set the Worker allowlist for the final public domain if direct browser access is needed. WordPress-hosted requests can use the authenticated proxy. Confirm HTTPS and microphone permissions on the final host.
3. In WordPress Settings → Answer Fern Voice, verify connection diagnostics, agent IDs, recording rights and limits. Test both regional routes after deployment.
4. Confirm approved privacy wording and retention, review the synthetic test history, and check billing and credits. Consider Turnstile before broader access. Test on a real iPhone and complete live German and Dutch and interruption tests.
5. To reproduce the agent settings, run `python3 wordpress/voice/tools/configure-agents.py` for a dry run. Add `--apply` only after reviewing the versioned settings and confirming the target agents. The script uses the local environment key. For a fresh pair of agents, run `provision.py` first and then apply the reviewed settings.
6. Rebuild the plugin archives with `python3 wordpress/package.py`. Build the SDK bundle from `wordpress/voice` with `npm ci` and `npx esbuild assets/js/voice.js --bundle --minify --outfile=assets/js/voice.bundle.js` after JavaScript changes. Export and deploy the review using the existing Cloudflare Pages workflow.

The Worker and review site are deployed. A production WordPress host and final legal approval remain outstanding.
