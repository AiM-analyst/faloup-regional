# AnswerFern voice Worker setup for ICT London

## Purpose

Move the AnswerFern voice API to ICT London's Cloudflare account and connect the WordPress site to it. Visitors can speak to Fern in their browser. ElevenLabs handles real-time audio and conversation processing. No telephone number is required for browser conversations.

## Current deployment

- Existing Worker https://answerfern-voice-api.abdullah-iyandamusa-c8a.workers.dev
- UK review https://answerfern-review.faloup-regional.pages.dev/uk/try-fern/
- EU review https://answerfern-review.faloup-regional.pages.dev/eu/try-fern/
- Worker source `wordpress/voice/worker/index.js`
- Cloudflare configuration `wordpress/voice/worker/wrangler.toml`
- Agent IDs `wordpress/voice/config/agent-ids.json`
- Voice IDs and languages `wordpress/voice/config/regions.json`
- WordPress integration `wordpress/voice/includes/api.php`
- Agent instructions `wordpress/voice/config/system-prompt.txt`
- Agent settings `wordpress/voice/tools/agent-settings.json`

The Worker requests short-lived signed ElevenLabs conversation URLs. It also manages session limits and checks conversation ownership before returning a review. The `LIMITS` binding uses the `VoiceLimits` Durable Object. The Worker contains the UK and EU workflow logic and imports configuration from the adjacent `config` directory.

## 1. Access and prerequisites

The ICT London administrator needs access to the ICT London Cloudflare account with permission to deploy Workers and create Durable Objects. The deployment also needs an ElevenLabs account with access to both conversational agents and their selected voices. Confirm the account's usage allowance and billing settings.

The WordPress host must support environment variables and outbound HTTPS requests. Install and activate the AnswerFern Voice plugin on the site. Keep the existing Worker available during migration.

Install Node.js and npm on the deployment computer. Open a terminal at the repository root, then enter the Worker folder.

```bash
cd wordpress/voice/worker
```

Use the ICT London account for the commands below. Cloudflare's authentication profile documentation explains how to isolate accounts if you already use Wrangler with another account.

```bash
npx wrangler login
npx wrangler whoami
```

Check the account name and ID. Add `account_id = "ICT_LONDON_ACCOUNT_ID"` near the top of `wrangler.toml` to pin the deployment to that account. Use the actual ID from the ICT London dashboard. If your login has access to multiple accounts, confirm the ID before deploying.

## 2. Prepare the ElevenLabs agents

The existing IDs are in `wordpress/voice/config/agent-ids.json`. The new API key must have access to those agents. If the agents belong to another ElevenLabs account, create equivalent agents in the ICT London ElevenLabs account or arrange an account transfer through ElevenLabs.

For newly created agents, review the provisioning scripts and agent settings in `wordpress/voice/tools/`. The provisioning script can create agents and writes their IDs to the local configuration. It reads `ELEVENLABS_API_KEY` from the environment or the repository's local `.env` file. Run it from a trusted terminal with the intended account's key configured.

```bash
python3 wordpress/voice/tools/provision.py
```

The script may reuse agents with matching names. Review the resulting IDs and confirm both agents' prompts, voice availability, authentication and duration settings in ElevenLabs. The Worker supplies dynamic variables including `workflow_context`, `preferred_language`, `region` and `session_nonce`. Configure the agent's first message and prompt to use the expected variables. The versioned agent settings and configuration script can be reviewed before applying changes.

If using new voice IDs, update `fern_uk` and `fern_eu` in `regions.json`. Keep the selected voice IDs consistent with the agents' permissions. The Worker supports English, French, German and Dutch in the current configuration.

## 3. Configure the Worker

In `wrangler.toml`, retain the Worker name, entry point, Durable Object binding and migration. Update `ALLOWED_ORIGINS` to the exact HTTPS origins that will call the Worker directly. An origin contains the scheme and hostname, with a port if applicable, and has no path or trailing slash.

For the existing review and eventual public website, an example is shown below. Include only domains that are actually in use.

```toml
[vars]
ALLOWED_ORIGINS = "https://answerfern-review.faloup-regional.pages.dev,https://answerfern.com,https://www.answerfern.com"
MAX_DAILY_SESSIONS = "30"
MAX_HOURLY_SESSIONS = "3"
SESSION_SECONDS = "180"
```

The review origin can be removed when it is no longer needed. Localhost entries are useful for development and can be omitted in production. The WordPress REST proxy authenticates with a separate shared secret and does not need its hostname in the direct browser allowlist.

The source's `SESSION_SECONDS` controls the reservation expiry window. The actual maximum conversation duration must also be configured on the ElevenLabs agents. The current target is 180 seconds.

## 4. Deploy and store secrets

Use the Worker folder from step 1. The first deployment creates the Worker and its Durable Object migration. The code defaults live voice to enabled, so configure it before sharing the new endpoint.

```bash
npx wrangler deploy
npx wrangler secret put ELEVENLABS_API_KEY
npx wrangler secret put WP_PROXY_SECRET
```

Enter the ElevenLabs API key at the first prompt. At the second prompt enter a long randomly generated value. Save the same value securely for the WordPress host. The Worker reads `WP_PROXY_SECRET` and WordPress reads `ANSWERFERN_VOICE_PROXY_SECRET`.

Generate a random value locally if needed using `openssl rand -hex 32`. Store it in the host's secret manager and enter it into the Cloudflare prompt. Avoid placing keys in source files, command history, screenshots or chat.

The deployment output gives the ICT London Worker URL, normally `https://answerfern-voice-api.<ictlondon-subdomain>.workers.dev`. Copy the exact URL. Enable the workers.dev route if that is the chosen endpoint. The Worker may also be attached to a custom domain under ICT London's Cloudflare zone.

For subsequent deployments, run `npx wrangler deploy` from the same folder. Keep the existing migration tag unless changing the Durable Object class definitions requires a new migration.

## 5. Connect WordPress

In the WordPress hosting environment, set these server variables through the host's secure configuration interface.

```text
ANSWERFERN_VOICE_API_URL=https://answerfern-voice-api.<ictlondon-subdomain>.workers.dev
ANSWERFERN_VOICE_PROXY_SECRET=<same value as WP_PROXY_SECRET>
```

Replace the URL with the actual deployment URL and the secret placeholder with the matching value. Ensure PHP can read the variables with `getenv()`. Restart PHP or refresh the environment if required by the host.

The integration reads these values in `wordpress/voice/includes/api.php`. Without the URL it defaults to the existing Worker. Without the proxy secret the WordPress voice connection returns an unavailable response.

Activate the AnswerFern Voice plugin. In WordPress, open **Settings → Answer Fern Voice**. Review the connection, agents, voices, regions and limits. Use **Diagnostics → Check connection** to check the backend. Changes saved in the plugin's agent and limit settings are stored in the new Worker's Durable Object.

If the static Cloudflare Pages review must use the new Worker, update the review export's Worker URL in `wordpress/export-review.py`, regenerate the review and deploy it to its existing Pages project. WordPress environment settings do not change an already exported static site.

## 6. Verify the browser experience

1. Open the UK Try Fern page on the connected site over HTTPS.
2. Start a live conversation and allow microphone access when prompted.
3. Ask a booking question, change the requested time and confirm that Fern responds.
4. End the session and check the call review and captured next step.
5. Repeat on the EU page. Check an available language option and the regional voice.
6. In WordPress, check Diagnostics and confirm the session reservations appear.
7. Check ElevenLabs usage and conversation settings in the ICT London account.

The browser needs microphone permission and a secure context. The live flow processes audio through ElevenLabs. Review consent notices, retention and processor settings before public launch. The existing configuration targeted disabled audio saving and seven-day conversation retention, which must be confirmed on the destination agents.

## 7. Limits and costs

The default limits are three session reservations per IP per hour, one active reservation per IP and 30 reservations per day globally. The target agent duration is 180 seconds. At those limits, the maximum connected duration is approximately 90 minutes per day if all reservations connect for the full duration.

Reservations include unsuccessful connection attempts and do not measure billed minutes. Check actual charges in ElevenLabs, including the selected model and plan. Shared networks may reach the per-IP limit together. The WordPress proxy uses the server's reported visitor IP, so verify trusted proxy handling on the host.

Origin checks and rate limits reduce abuse. Origin headers can be forged by non-browser clients. Review abuse protection and consider a challenge before a wider launch.

## Troubleshooting

| Symptom | Check |
| --- | --- |
| Origin not allowed | Check the exact site origin in `ALLOWED_ORIGINS` and redeploy. |
| WordPress reports unavailable | Check both environment variables and confirm the shared secret matches. |
| ElevenLabs connection fails | Check key permissions, agent IDs, agent authentication settings and voice availability. |
| Rate limit reached | Check hourly and daily reservations in Diagnostics. Wait for the relevant window or adjust limits in the plugin. |
| Microphone does not start | Check HTTPS, browser microphone permissions and the selected input device. |
| Review is pending | Allow ElevenLabs to finish processing, then retry. Confirm the agent and session nonce configuration. |
| Settings cannot be saved | Check the shared proxy secret and access to the Worker's admin endpoints. |

## Rollback

Restore the previous `ANSWERFERN_VOICE_API_URL` and its matching proxy secret on the WordPress host. If the static review was changed, restore its previous Worker URL and redeploy the review. Keep the previous Worker and agents until the ICT London deployment is confirmed.

## References

- Cloudflare Wrangler https://developers.cloudflare.com/workers/wrangler/
- Cloudflare Worker secrets https://developers.cloudflare.com/workers/configuration/secrets/
- Cloudflare Wrangler configuration https://developers.cloudflare.com/workers/wrangler/configuration/
- Cloudflare authentication profiles https://developers.cloudflare.com/workers/wrangler/profiles/
- ElevenLabs documentation https://elevenlabs.io/docs

This guide describes the migration procedure. The ICT London account deployment and its live voice verification still need to be completed.
