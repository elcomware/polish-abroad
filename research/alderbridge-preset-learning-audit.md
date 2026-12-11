# Alderbridge preset learning audit — 11 December 2026

## Decision

Alderbridge is a useful source for Polish Abroad’s Saturday School: an audience-based front desk, clear learning pathways, helpful parent links, editable navigation and a practical footer. Its complete international-school information model is far larger than this charity brief. Reuse the selected patterns and native editing architecture; keep the agreed small bilingual site scope.

This is a read-only audit of the supplied Rev7 HTML reference, its included screenshots, and the actual WordPress implementation at **2f5909ce898600f77d9d333d2e83f7b5209d31ea**, on `validation/studio-setup-workspace-20261210`. That candidate identifies itself as **0.5.1-rc.13**, not 0.5.2. No Site files were changed, no bundled reference script was executed, and no new browser/native-runtime acceptance is claimed.

## Exact reference inspected

Archive: `references/Alderbridge-International-School-Full-Preview-Rev7.zip`.

- Size: **6,839,906 bytes**; **319 ZIP entries**.
- SHA-256: **a4fc2b58fff3607c4f7723c1b1985432116d08d30ae964e7eb7c49fd6251a680** — downloaded bytes matched the repository manifest.
- The ZIP contains built HTML, CSS/JS, supporting data and screenshots. It is a design reference, not a WordPress installer.
- Inspected actual `preview/index.html`, shared `site.css/site.js`, revision CSS/JS, Rev6/Rev7 handoff descriptions, and the supplied Homepage, Portal Menu and Mobile Portals screenshots.
- Reference originals remain separate from client-theme assets. None of the school imagery, crest, address or fictional content was copied to the Polish Abroad Site.

[Reference archive](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/references/Alderbridge-International-School-Full-Preview-Rev7.zip) · [manifest](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/references/manifest.json) · [reference status](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/references/README.md)

## What the reference and WordPress code actually do

| Area | Reference / native implementation findings | Appropriate Polish Abroad reuse |
| --- | --- | --- |
| Header | The reference has a dark utility bar, light brand/navigation row, and a separate visit CTA. Utility disclosures expose Portals and Contact; Careers, Search and Language sit opposite. Native `ecs_alderbridge_presentation()` recreates the structure with editable Groups, Paragraphs, Details and core Navigation. | A small utility row for Contact and EN/PL, clear organisation logo, a short main menu, and one relevant action. Add a School information disclosure if its destinations justify it. |
| Main dropdowns | The HTML reference uses bespoke button-driven rich panels with descriptions and overview links. Its JS handles ArrowDown entry, Escape, outside click and a mobile menu. Native WordPress uses `core/navigation`, `core/navigation-submenu` and `core/navigation-link`, with page IDs where available. Its CSS anchors desktop submenu panels to the header row. It is not the same bespoke reference DOM. | Prefer the native submenu structure for a manageable school section. If rich descriptions/features are explicitly selected, the existing retained Mega Navigation block is a separate proven editing option; do not claim Alderbridge already imports the reference rich panel unchanged. |
| School/programme organisation | Four headline groups: Learning, Admissions, Campus life and About. Learning contains stages and qualifications; other groups contain parent, calendar, school-life and organisation routes. Native JSON holds **51 logical pages in EN/FR/PT/AR: 204 localized records**. | A compact Saturday School overview with approved class/learning information, parent information, term dates/news and enquiry route. The four-stage international curriculum, IGCSE/IB, admissions pipeline, transport, dining and staff directories are not implied by the Polish Abroad brief. |
| Hero/front desk | The reference combines a large photographic/optional-film opening, headline/CTAs on the left, and a light “What brings you here?” card on the right. The card separates New families and Current families. Native content remains Groups/Headings/Paragraph links. `alderbridge-desk.js` enhances two valid groups into accessible tabs, with arrows/Home/End, ARIA state and a usable unenhanced fallback. | This is the strongest reusable school pattern: “New to Saturday School” and “Current families”, each with two or three real links. It could live on the school page without turning the charity home into a large-school admissions site. |
| Shortcut rail | The HTML prototype has a fixed, scroll-revealed school shortcut rail; revision CSS changes its placement on smaller screens. The candidate native generator instead creates a `core/details` shortcut block with `showContent:true` and `open`. Its CSS places that block in the footer grid; only Back to top remains fixed. | Reuse the native open, in-flow quick-links section. Keep it clearly separate from Back to top. Avoid a floating panel covering the community photo, content or form. |
| Mobile | Reference navigation switches at 1159px and the front desk follows the hero. Native CSS has a compact WordPress menu below 600px, a second navigation row from 600–1050px, and a single desktop row above that. The hero/front desk stack below 56rem. Learning cards collapse four → two → one; footer collapses three → two → one. | Preserve the compact native menu and logical reading order, with a full-width front-desk card after the introductory content. Confirm behavior after Polish labels and the real logo are inserted; the supplied screenshot is reference evidence, not proof of the new site's layout. |
| Footer | Reference has a dark identity/address/map column plus grouped school, learning, admissions and contact links. Its address is explicitly fictional. Native footer is three editable columns, omits a fabricated address/map, and uses local campus/help routes only where installed. | Organisation identity/location, school/community links, and contact/support information. Use Polish Abroad's verified details and its existing logo. Retain native editable blocks and one credit/copyright row. |
| Language | Reference EN/FR/PT/AR uses alternate links and supports RTL. Native code selects localized header/footer template parts through the current content language and retained localization helpers. The source catalogue and several helper-copy arrays contain those four languages only. | EN+PL must be supplied deliberately. Registering `pl` alone does not translate this preset. Create complete Polish content, menu labels, footer copy and front-desk/control labels, then link exact counterpart pages. The shared layout and tab enhancer can be reused without importing four-language sample content. |

## Important implementation distinctions

**Native editability is stronger than our current custom shell.** Alderbridge’s page template uses real `core/template-part` blocks for header and footer; its presentation generator produces an editable block tree. This supports the correction already identified for Polish Abroad: replace JSON-rendered whole headers/footers with native template parts and editable menus. A renderer should honour saved WordPress parts rather than reread the original packaged HTML on every request.

**The front-desk panel is progressive enhancement.** The native desk script only creates tabs when exactly two labelled, linked panels are present. Without that enhancement, the headings and routes remain ordinary content. The optional campus deck has labelled Previous/Next controls and an announced position; the candidate’s film code delegates playback eligibility to the shared motion controller. These media controls are optional and do not justify adding a film or carousel when the organisation has no suitable material.

**Existing photographs constrain the hero treatment.** Polish Abroad’s supplied Facebook photographs are portraits, and the user requested their exact images without crops. Alderbridge’s photographic hero uses `object-fit:cover`; its arched learning-card images also crop. Reuse the typography, spacing and front-desk relationship without applying those crops to the family or handmade card. Keep those exact photographs in a natural-ratio image region. A future wide photograph could support the full-width hero if Polish Abroad supplies one.

**Portal UI is not portal functionality.** The reference's Eduka/EduPilot/Parent Portal entries lead to local explanatory/demo routes. Its sample family workspace explicitly creates no credentials, and its visit form does not book an appointment. The native school sections likewise state that no youth accounts or portals are installed. Polish Abroad’s WordPress Administrator/Editor demo accounts are unrelated to a family portal. No student system, application workflow, fee payment, appointment service or portal integration should enter the £3,500 scope by implication.

## Bounded reuse recommendation

For the school section, combine an editable Alderbridge-style header/footer foundation with:

1. A concise school introduction using Polish Abroad’s real logo and approved wording.
2. A two-audience front-desk panel: prospective families and current families.
3. Two to four genuine learning/activity links, with optional plain icons.
4. A parent-information group containing only confirmed useful destinations.
5. Existing native News/Events content, scoped or linked appropriately.
6. An open in-flow quick-links section and a compact footer.

The charity's global organisation/community structure should still guide the overall website. This audit adds school-specific patterns; it does not replace the parent's Harbour/Canopy comparison or authorize an unmerged framework upgrade.

## Exact WordPress source evidence

- [Catalogue, header/navigation, open shortcuts and localized presentation](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/presets/alderbridge.php) — especially `ecs_alderbridge_navigation_item()`, `ecs_alderbridge_utility_group()`, `ecs_alderbridge_presentation()`.
- [Native catalogue data](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/presets/alderbridge/first-slice.json) — Git blob `0dc2e61cc2a4dd2ff967afdde170cff7f75c45b0`; the local model matched this exact blob before the 51/204 count was reported.
- [Home groups, cards and campus deck](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/presets/alderbridge/home-body.php).
- [Editable three-column footer](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/presets/alderbridge/site-footer.php).
- [Native page template](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/packages/base-theme/templates/alderbridge-page.html).
- [Presentation and responsive CSS](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/packages/base-theme/styles/alderbridge.css).
- [Audience-tab enhancement](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/packages/base-theme/assets/alderbridge-desk.js).
- [Optional film and manual campus deck](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/packages/base-theme/assets/alderbridge-campus.js).
- [Localized native template-part selection](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/packages/base-theme/functions.php).

Local evidence root: `/workspace/scratch/5eee400842cb/research/alderbridge-learning/`. It contains the exact unchanged reference ZIP, extracted reference text/screenshots, and the candidate source files inspected. These remain research inputs, not published Polish Abroad assets.

