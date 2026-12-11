# Elcomware WordPress Studio: Polish Abroad bid audit
Checked 11 December 2026. Read-only GitHub audit; no repository branches, releases or files changed. The local files below are isolated copies and demonstration work.

## Recommendation

Use Elcomware Studio's retained WordPress foundation, with a new, small Polish Abroad child theme and approved bilingual content. Reuse the block patterns, icon framework and native translation workflow. Do not import the entire conservation-oriented Canopy catalogue or promise every cross-industry feature. Harbour's community pathways and Alderbridge's school-information patterns are closer to this organisation's needs; they should inform the new design without carrying fictional programmes, claims, marks or photographs.

This is stronger evidence than the old "unfinished alpha" memory: main now includes the merged Studio 0.5.0 work, with successful exact-main source, native SQL and separate-host-restore workflows. It is still not evidence of a Polish Abroad client launch, their hosting, their mail delivery, or reviewed Polish copy.

## Exact source and qualification evidence

- Repository is currently **private**. GitHub connector read access succeeded; direct unauthenticated clone failed. Do not publish agency source or the complete installer.
- Main: `9c268a9c4f448c6b89cc03110a240ba5cfc83870`.
- [PR #5](https://github.com/elcomware/wordpress-studio/pull/5), "Prepare Elcomware Studio 0.5.0", merged 10 December 2026.
- Exact-main source checks: [48589329882](https://github.com/elcomware/wordpress-studio/actions/runs/48589329882), completed success.
- Exact-main native SQL: [48589329881](https://github.com/elcomware/wordpress-studio/actions/runs/48589329881), completed success.
- Exact-main separate-host restore: [48589329620](https://github.com/elcomware/wordpress-studio/actions/runs/48589329620), completed success.
- [Release acceptance](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/docs/STUDIO-0.5.0-READINESS.md) explicitly separates synthetic qualification from client-host, provider and asset approval.
- [Fresh-preset qualification](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/docs/FRESH-PRESET-QUALIFICATION.md) records five native starter cohorts and 325 public routes after Studio removal on its cited earlier exact candidate. Do not attribute those route counts to a new Polish Abroad demo without running it.

The package header is version 0.5.0. A release tag was not verified in this audit.

## Requirement fit

| Polish Abroad need | Verified foundation | Work still required for this bid |
|---|---|---|
| WordPress CMS for volunteers | Native Gutenberg block content, Pages/Posts, retained Base theme; Studio removed | Simplify navigation, provide training, install exact child theme |
| English and Polish | Site-owned registry can define pl/Polski/pl-PL/pl_PL/LTR; native peer relations and routes | Register/enable EN+PL, create actual Polish pages, review all UI/copy and missing-translation behavior |
| News | Standard WordPress Posts and native query patterns | Appropriate categories, paired languages, archive/editor training |
| Events | No dedicated events runtime appears in supported modules | Scope an actual date/venue/event model or a deliberately simple editable events page; test ordering/timezone/ICS if promised |
| Contact forms | Native private request inbox with input protection exists | Configure approved forms; Polish labels/errors; mail delivery needs additional verified integration |
| Administrator/editor access | WordPress native capabilities, no custom login; admin-only configuration | Create separate named demo accounts; verify edit-vs-settings boundary |
| Mobile/accessibility | Native preset checks exist; original SVG labels, focus controls, responsive theme | Test the new actual EN/PL layouts and content; do not claim a WCAG certificate |
| Maintenance | Client retains theme/runtime independently of Studio | Update URI:false means these custom packages need planned Elcomware updates; budget support explicitly |

Sources: [runtime plugin](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/elcomware-site-features.php), [localization runtime](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/docs/localization-runtime.md), [native review workflow](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/docs/localization-review-workflow.md), [Canopy catalogue](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/presets/canopy.php), [Harbour catalogue](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/presets/youth.php).

## Polish specifics

The built-in languages are EN, FR, PT, AR and ES. Polish is supported through the site-owned registry; it is not a supplied translated preset. Registering a language neither translates existing content nor installs WordPress language packs. It must be explicitly enabled afterwards. Public EN and PL pages should have their own native records, true translated URL equivalents and no link to an unpublished translation.

Recommended region: English en-GB and Polish pl-PL; Europe/London timezone and GBP currency in both. A Polish-language interface does not imply PLN billing or Warsaw event times.

Native form-copy maps do not currently contain Polish. They fall back to English/gettext. Translate form labels, validation, acknowledgement and confirmation messages, navigation, accessibility labels and metadata; reviewing page prose alone is insufficient.

Evidence: [registry source](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/modules/localization/language-registry.php), [form copy](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/modules/service-requests/words.php), [regional layer](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/modules/localization/region.php).

## Important boundaries

1. **Contact mail is not delivered by the existing request module.** Its public source states that it stores locally without sending email. Do not promise working delivery based only on the successful inbox. Use a tested contact/mail solution with the client's approved sender settings before launch.
2. **Studio is the agency setup tool.** The customer needs Base and only chosen Site Features, not the setup tool or every preset.
3. **Disabling localization preserves records but suspends translated routes.** "Portable native content" does not mean the bilingual site runs without its translation runtime.
4. **No full generic event/calendar workflow was demonstrated.** A feature list must match the event implementation actually delivered.
5. **Rights are separate from GPL code.** Source records flag some supplied Harbour photographs as uncleared for client distribution. Do not use them as Polish Abroad participants or activities. CODESRIA-specific marks/heritage designs should likewise not be recoloured into the charity's identity.
6. **No production switch is needed for a bid demo.** Build a fresh disposable site; leave the current charity website untouched. Source switching/recovery features are useful for later migration, not required to prove this concept.
7. **Custom update ownership matters.** Base and Site Features header use Update URI:false; document how Elcomware supplies compatible updates and how the client can move host with source and backups.

Sources: [request public source](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/modules/service-requests/public.php), [asset review](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/docs/studio-client-asset-review.md), [asset licences](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/docs/asset-licences.md), [delivery gates](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/docs/DELIVERY-GATES.md).

## Downloaded exact CI packages

Current-main Actions artifact ID **16426241821**, source-check run 48589329882, artifact expiration 24 December 2026. Downloaded in this isolated task and extracted only the two retained packages; no full Studio or supplied photo/video catalogue extracted into the runtime folder.

Path: /workspace/scratch/5eee400842cb/research/studio-runtime/

| Item | Bytes | SHA-256 |
|---|---:|---|
| Original installer inside Actions artifact | 33,073,397 | 35256f4cb40348f24ef8b5b417c354a0722b51ca11a20b06c9352225ce2e4abf |
| elcomware-base-0.5.0.zip | 280,722 | 1690fa52a110cfb84d96c03fe555c926dca155385646cce247f35df3acdd8479 |
| elcomware-site-features-0.5.0.zip | 290,956 | 4c3aac8469dc4d530b7e5b4a7be4ed3d8d2e7e88a9c4271a5a1e422826fdf368 |

The installer digest matched its CI sidecar and manifest. The child packages remain byte-exact. Theme slug: **elcomware-base**. Plugin activation path: **elcomware-site-features/elcomware-site-features.php**. The distributed code includes GPL-2.0-or-later notices and licence text. The NGO pack's manifest describes original Elcomware vector artwork under GPL-2.0-or-later.

The retained Base still includes unrelated starter styles, original sample marks, its theme screenshot, and a font licence. A new child theme must override page/index/front-page/header/footer presentation. Do not display the Harbour, Canopy, Alderbridge, Auvrell or Cairnfield identities. Review/remove unused reference preview material before a public distribution; if repackaged, record new hashes and do not call that derivative byte-exact.

## Demo scaffolding prepared

- setup-demo.php: marked disposable setup; named admin/editor placeholders; enables only localization and icons; adds Polish; selects the NGO icon pack; configures London/GBP; no real mail or provider configuration.
- build-blueprint.py: bundles the two retained ZIPs and optionally a new child-theme ZIP plus separate reviewed seed PHP. It never bundles the private Studio installer.
- Blueprint is configured with native login, separate accounts and no automatic login. Root supplies demonstration-only credentials before distribution.
- Do not use production credentials: a shared Playground bundle is inspectable.
- Seed native English page first with ecs_localization_assign(english_id,'en'), then its Polish peer with ecs_localization_assign(polish_id,'pl',english_id). Use real translated copy and label it as a concept pending native speaker approval.

WordPress official documentation used: [Blueprint steps](https://developer.wordpress.org/playground/blueprints/steps/), [using bundles and public URLs](https://developer.wordpress.org/playground/blueprints/using-blueprints/). Browser WordPress Playground is a disposable in-browser WordPress environment; a reviewed public link does not itself establish a persistent shared PHP/MySQL hosting service.

## New demo verification status

The exact retained runtime passed native verification on WordPress 7.2 / PHP 8.3.37 through official Playground CLI 3.1.68. Receipt: research/studio-runtime/proof/native-polish-verification.json. It verifies both named password logins, native editor content rights and denial of site administration, explicit Polish registration and enabled EN/PL profiles, exact peer permalinks, London/GBP preferences, Polish accessible labels on original NGO SVGs, and Studio absence.

The new Polish Abroad child theme and content plugin are packaged from the reviewed 24-record bilingual catalogue. The final native HTTP/API test passed **77 checks across 10 English/Polish public routes** on bundle SHA-256 `93e1b8885324d2a6e28c07314cad7ed2e8fc794a8fed337090b81b07bc44c0c5`. Receipt: research/native-final-wordpress-receipt.json. It verifies 20 Pages, 2 News posts, removal of default comments, the client dashboard widget, corrected named-account login guidance, both native password logins, editor denial of site/plugin/user administration, native content edits visible on a separate public request, structured event date/venue persistence, private drafts inaccessible anonymously, exact counterpart links, and demonstration forms with no submit action or submitted field names.

Actual managed-browser visual and Gutenberg checks belong to the root browser session. No public deployment, production mail provider, client translation approval or accessibility certification is inferred from the native proof. The contact and volunteering forms intentionally only validate locally, and illustrative event dates remain to be confirmed.

