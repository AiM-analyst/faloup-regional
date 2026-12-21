# Answer Fern final experience

## Review links

- [UK home](https://answerfern-review.faloup-regional.pages.dev/uk/)
- [EU home](https://answerfern-review.faloup-regional.pages.dev/eu/)
- [UK Try Fern](https://answerfern-review.faloup-regional.pages.dev/uk/try-fern/)
- [EU Try Fern](https://answerfern-review.faloup-regional.pages.dev/eu/try-fern/)

The canonical review alias supports live voice. The review export is noindex. WordPress and Elementor remain the editing environment.

## Editorial and design changes

The existing visual system, regional routes, recordings, agents and Worker remain in use. No recordings were regenerated. The editable homepage and Try Fern pages now follow the journey from a business problem to a conversation, its outcome, a personal trial and the next step. The 16 industry pages, feature pages, company, trust, pricing and guide content were refined. The company page identifies Answer Fern as a product of ICT London.

The following are the main exact headline changes. The complete regional paragraphs, transitions, buttons and editable section definitions are in [seed-final.php](seed-final.php). Interactive content and labels are in [final-experience.php](theme/final-experience.php), [refinement.php](theme/refinement.php) and the voice plugin shortcodes.

| Section | New headline |
| --- | --- |
| Hero | Your customers call. Your business keeps moving. |
| Problem | The phone rings. But your team is already busy. |
| Appointment | Thursday morning doesn't suit Maya. / Maya needs a different appointment time. |
| Adaptability | People change their minds. Fern follows the conversation. |
| Control | Your business. Your answers. Your rules. |
| Enquiries | Keep the conversation moving after the first call. |
| Handover | Know when a person needs to take over. |
| Record | Give your team the details, not another task. |
| Analytics | See what happened while your team was working. |
| Languages | Different languages. The same conversation. |
| Systems | Make customer conversations useful beyond the call. |
| Industries | See where Fern fits into your business. |
| Experience | Now imagine Fern answering your calls. |
| Pricing | Understand what your conversations could cost. |
| Trust | Your business decides how conversations are handled. |
| Resources | Understand what AI voice agents mean for your business. |
| Final action | Let's make every conversation count. |
| Try Fern | Talk to Fern. See how it responds. |
| Company | Helping businesses make more of every conversation. |

The appointment player is now Maya's appointment call, labelled Example customer conversation. Chapters, seeking and transcript highlighting remain functional. The enquiry filter uses Enquiry qualified, Question resolved, Callback requested, Follow-up required and No further action where applicable to the existing fictional records. The handover states distinguish a supported transfer, a callback offer and a declined callback. The structured record uses Customer request, Information collected, Conversation outcome, Human involvement and Next action.

The existing seven-day data is unchanged. The chart updates the headline, supporting line and six metrics together. The default is 96 of 120 calls answered, with 33 appointments, 45 resolved enquiries, 18 callbacks and 24 unanswered calls. It is labelled Illustrative business activity.

UK wording uses British English, local time conventions and GBP when approved rates exist. EU wording uses international English, 24-hour examples and EUR when approved rates exist. Neither region has approved rates configured, so both display the regional pricing enquiry message. No prices were invented. The calculator remains available when approved rates are entered in WordPress.

## Branding and privacy

Optional provider names were removed from public voice controls, labels, player copy and marketing pages. The voice options are Fern — UK and Fern — International. Provider identifiers remain in configuration and technical integration code. The public copy and metadata were scanned across 105 regional pages. ElevenLabs appears in the trust and privacy disclosures to identify the actual processor.

The user confirmed a paid plan was active when the recordings were generated. [ElevenLabs licensing guidance](https://elevenlabs.io/docs/help-center/legal/can-i-publish-the-content-i-generate-on-the-platform) makes commercial use subject to applicable terms and rights. No optional promotional attribution was retained. The software licence notices are included in `voice/THIRD-PARTY-NOTICES.txt`. Final commercial and legal approval remains outstanding.

The demonstration notice explains speech processing and possible transcription and links to the regional privacy draft. New calls have audio saving disabled and seven-day conversation retention configured on both agents. Earlier calls may have different settings. The privacy drafts identify the processor and remain subject to legal review. No data-residency or certification claims were added.

## Implementation and preservation

- Elementor sections and shortcodes remain editable. The version 50 seed updates the specified pages. The seed now clears Elementor element caches when saving.
- Existing recordings, two previews, voice IDs and both regional agent IDs are retained. No audio generation or agent replacement was performed.
- The live interface has branded status messages, language selection, voice previews, custom business instructions and actual post-call summaries.
- The homepage business instructions transfer to the custom trial through session storage. The visitor's greeting and approved information are preserved.
- The integration examples describe possible connections. They do not claim an active CRM, calendar or telephone connection.
- The review export is static. Booking forms are deliberately disabled in the review export and must be tested on an approved WordPress host with a configured calendar or request workflow. No real booking was submitted.

## Verification

| Check | Result |
| --- | --- |
| UK and EU local desktop, tablet, mobile Chromium | Passed at 1440, 768 and 390 pixels |
| UK and EU public review desktop, tablet, mobile Chromium | Passed at 1440, 768 and 390 pixels |
| WebKit iPhone 13 emulation | Both regions passed navigation and audio playback, with no page errors |
| Real iPhone Safari | Pending physical-device testing |
| CTA paths and fragments | 105 regional pages checked, no missing internal paths or fragment targets |
| Interactive analytics, enquiries, handover, language and custom configuration | Passed browser checks, including configuration transfer |
| UK live voice | Public review connected, simulated permission denial recovered, interruption event and changed request observed |
| EU live voice | Earlier public Dutch and current local Dutch sessions responded; current public retest hit the hourly limit |
| French and German live voice | French and German local sessions returned matching spoken-language responses |
| Recordings | 18 manifests checked against source text and file durations, all timestamps within duration. Previous browser playback checks covered all 20 files |
| Human listening review | Pending full human review of every recording and translation |
| Operator disable switch | Disabled session returned HTTP 503, configuration restored and verified |
| Usage monitoring | Seven days of UTC reservation counts available in Settings → Answer Fern Voice → Diagnostics. Actual billed usage is in ElevenLabs |
| WordPress and PHP | Elementor and voice plugin active, PHP syntax checks passed |

The permission denial was simulated in Chromium before granting a working synthetic microphone. Browser testing does not establish telephone-network integration. The live language checks used synthetic speech. The hourly limit was retained throughout testing.

## Security and launch blockers

The Worker retains signed sessions, origin checks, authenticated administration, a three-session hourly IP limit, one active session per IP, 30 daily reservations and a 180-second agent limit. The operator can disable new live sessions in the WordPress voice limits settings. Rate limits and origin checks offer basic abuse protection. A public bot challenge and operational alerts are recommended before broad launch. Reservations are not billed minutes. Check actual billing and credits with the provider.

Production WordPress hosting, final domain configuration, approved legal and commercial wording, rights review, approved regional rates and real-device testing remain pending. Configure the final host's secrets and deny direct access to the plugin configuration directory on non-Apache hosts. The Worker allowlist currently targets the review alias and local development. Production requires the approved domain and HTTPS. No production WordPress deployment was made.

## Checkpoint and backups

The baseline was `b9c2281`, tagged locally as `answerfern-final-iteration-baseline-20261221`. Before modifications, the database and Elementor content were backed up to the private local directory `~/.local/share/answerfern-backups/final-iteration/`. These backups are excluded from Git.

Implementation commit: `0ec612b513af480cab8ba2b59d87160dd2614a85`.

## Before and after screenshots

### UK

![Before UK home](screenshots/final-iteration/before-uk-home.png)
![After UK home](screenshots/final-iteration/after-uk-home.png)
![Before UK appointment](screenshots/final-iteration/before-uk-appointment.png)
![After UK appointment](screenshots/final-iteration/after-uk-appointment.png)
![Before UK analytics](screenshots/final-iteration/before-uk-analytics.png)
![After UK analytics](screenshots/final-iteration/after-uk-analytics.png)
![Before UK languages](screenshots/final-iteration/before-uk-language.png)
![After UK languages](screenshots/final-iteration/after-uk-language.png)
![Before UK Try Fern](screenshots/final-iteration/before-uk-try.png)
![After UK Try Fern](screenshots/final-iteration/after-uk-try.png)

### EU

![Before EU home](screenshots/final-iteration/before-eu-home.png)
![After EU home](screenshots/final-iteration/after-eu-home.png)
![Before EU appointment](screenshots/final-iteration/before-eu-appointment.png)
![After EU appointment](screenshots/final-iteration/after-eu-appointment.png)
![Before EU analytics](screenshots/final-iteration/before-eu-analytics.png)
![After EU analytics](screenshots/final-iteration/after-eu-analytics.png)
![Before EU languages](screenshots/final-iteration/before-eu-language.png)
![After EU languages](screenshots/final-iteration/after-eu-language.png)
![Before EU Try Fern](screenshots/final-iteration/before-eu-try.png)
![After EU Try Fern](screenshots/final-iteration/after-eu-try.png)
