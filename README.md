# Polish Abroad — Stronger for Tomorrow

Independent Elcomware proposal demonstration, prepared 11 December 2026. This is a review concept, not an adopted identity, completed client commission or the charity's live website.

## Public checkpoint and project files

This repository preserves the current Elcomware website proposal, native WordPress demonstration, editable communications samples, screenshots, source studies and unsent correspondence drafts. The published website source was frozen at commit `b9fd69490261d9a5d698024a29e423683233ae90`; the repository adds the completed handover materials and the final publication receipt.

- [Live bilingual concept](https://polish-abroad-elcomware-concept.sumelong.chatgpt.site/)
- [Review page and WordPress demonstration accounts](https://polish-abroad-elcomware-concept.sumelong.chatgpt.site/review/)
- [Complete project index](PROJECT-INDEX.md)
- [Source-labelled photo library](photo-library/) — official websites, Facebook previews and partner publications, with a complete source catalogue.
- [Technical and financial proposal PDF](deliverables/Polish-Abroad-Technical-Financial-Proposal.pdf)
- [Concept and sample review PDF](deliverables/Polish-Abroad-Concept-and-Samples.pdf)
- [Complete submission pack and exact ZIP restoration](deliverables/RESTORE-SUBMISSION-PACK.md)
- [Editable samples](samples/), [screenshots](screenshots/), [supplier working notes](notes/)

The quotation and correspondence are proposal-stage materials. The email drafts remain unsent. Public repository access does not imply Polish Abroad has appointed Elcomware, accepted the proposal, approved the optional logo concept or granted an open licence to its photographs or mark. See [third-party notices](THIRD-PARTY-NOTICES.md).

The largest submission ZIP is preserved intact inside a lossless `.zip.xz` wrapper to fit the connected upload limit. Run `python scripts/restore-submission-pack.py` to restore and SHA-256 verify the original ZIP. Individual PDFs, Office templates, screenshots and all website sources remain directly accessible.

## Source-labelled photo library

The [photo library](photo-library/) preserves 392 image files collected on 11 December 2026 in separate main-website, Saturday School, Facebook and partner-source folders. Instagram and LinkedIn folders record the account-verification gaps. The [photograph index](photo-library/PHOTOGRAPHS.md), [Facebook visual index](photo-library/facebook/INDEX.md) and [CSV catalogue](photo-library/CATALOGUE.csv) provide direct access to the images and their sources.

The collection includes photographs and graphics; Facebook thumbnails are explicitly identified as small display versions. Coverage limits and checksum verification are documented in the folder README. This addition archives research assets; it does not change or deploy the website.

## Review entry points

- `/review/`: design links, demonstration accounts and boundaries.
- `/`: English design preview.
- `/pl/`: Polish design preview.
- `/review/mobile/`: a responsive preview with a width control and a 390 CSS-pixel default iframe, not a physical-device test.
- `/demo/`: real WordPress using the official WordPress Playground runtime.

The user approved public review by link. The WordPress instance runs separately in each reviewer's browser; the deliberately published credentials apply only to that disposable demonstration. The final native build and matching static review have passed the scoped checks described in `VERIFICATION.md`. The matching public version was deployed successfully on 11 December 2026. The public review, updated Home/menu and a fresh public Editor WordPress launch were inspected; evidence is recorded in `verification/final-browser-visual-receipt.json`.

## Implementation and preset reuse

The site has 20 linked English/Polish core Pages, two example News posts and two example Events. Editable native block content and translation relationships are defined in `dist/assets/site-content.json`. A focused Polish Abroad child theme and small Events/content plugin adapt that content for WordPress.

The retained **Elcomware Base 0.5.0** theme and **Elcomware Site Features 0.5.0** plugin come from merged main commit `9c268a9c4f448c6b89cc03110a240ba5cfc83870`. Localization, icons and the existing Mega Navigation module are selected. Licence notices are preserved. The agency Studio installer is absent; the client runtime does not require it after handover. No WordPress core files were modified.

The original Harbour, Canopy and Alderbridge HTML/CSS/JavaScript references and their native counterparts informed the client-specific composition. Harbour supplies the split welcome and rich menu-panel approach; Canopy supplies the restrained shared frame, in-flow shortcuts and retained Back to top interaction; Alderbridge supplies the School new/current-family desk and its existing progressive keyboard-tab script. No complete named preset or full CODESRIA institutional stack is installed.

Shared English/Polish headers and footers are actual `core/template-part` content, with native Site Logo and the retained `elcomware/mega-navigation` block. Administrator saves govern the frontend. A small dynamic language control resolves the current page's real counterpart. Ordinary Editors retain content/media responsibilities without template-management privileges. The School desk links to real page sections and enquiries; it does not introduce enrolment administration, pupil accounts, fee payments or a parent portal.

The version study was pinned to the newer `0.5.1-rc.13` reference candidate. A later same-day live check found all three development-branch headers at **0.5.1-rc.15**, commit `e4348aff6baf9fe78b7ea3a41b2a11f310b49b67`, while main still reports 0.5.0. No 0.5.2 release was verified. The installed runtime remains the audited merged 0.5.0 packages.

## Build and source ownership

`dist/` is the deployable output for this buildless review Site. The native WordPress bundle is rebuilt from reviewed source with:

```sh
python wordpress/build-demo.py
```

`build_preview.py` compiles the static routes from the verified anonymous WordPress HTML snapshot at `wordpress/preview-export.json`. It retains native inline styles, maps native page/media URLs to static destinations and attaches the retained frontend scripts. It does not regenerate editorial content or maintain a second navigation renderer. Refresh the snapshot and its verification receipt after changes to native source before rebuilding the static preview:

```sh
python build_preview.py
```

The proposed production website uses ordinary organisation-owned WordPress hosting. This static review host is not a PHP/MySQL production or persistent shared staging server.

## WordPress demonstration

Open `/demo/` to start the runtime, or use the role shortcuts in `/review/`. Each launch creates a browser-local instance. Reloading starts a fresh demo; one reviewer's edits are not shared with another reviewer. The runtime requires access to the official WordPress Playground service.

| Role | Username | Demonstration password |
| --- | --- | --- |
| Administrator | `pa_admin` | `Demo-PA-Admin-2026!` |
| Editor | `pa_editor` | `Demo-PA-Editor-2026!` |

These credentials must never be reused in production. There are no client records or mail credentials. Forms demonstrate validation only: they do not send or save submissions. Use fictional content.

## Verification

The current bundle passed **86 focused native checks** covering logins, content/admin role boundaries, saved header/footer and Site Logo ownership, page-ID navigation following a changed permalink, anchor preservation and exclusion of unpublished targets. All temporary mutations were restored. Clean anonymous HTML for all 24 routes was then exported; those 24 artifacts are not 24 additional behavioral tests.

An independent source reviewer found and verified fixes for a shortcut-panel contrast conflict and an icon-block seed mismatch. The current Administrator dashboard, native Header — English/Mega Navigation controls and Home block editor were inspected in the managed browser. The Home icons appear as three Custom HTML blocks alongside valid native content blocks, without a recovery warning; the native frontend visually matched the static composition. The native-derived static review passed focused desktop, 390px mobile and 700/701px navigation-boundary checks, including menu Escape/focus, School keyboard tabs and Back to top. A static check resolved 1,007 local URL targets without a missing target. Full scope and public-deployment evidence are recorded in `VERIFICATION.md`.

Earlier bundles passed 77 broader native functional checks and 49 photo-specific checks. Those are retained baseline records, not claims that either old suite was rerun against this final bundle. These checks do not establish complete production accessibility certification, fluent Polish approval, real-device testing, mail delivery or host acceptance.

## Identity and content

The original Polish Abroad logo is retained. Home and Saturday School use two unaltered photographs from the organisation's public Facebook post, showing a family achievement and pupil-created Christmas card. Their source, dimensions, hashes and rights boundary are recorded in `dist/assets/photo-provenance.json`. Production originals and publication/consent arrangements require Polish Abroad's approval. Photographs retain their complete portrait content.

Sample news and events are labelled; event dates remain to be confirmed. Draft Polish wording requires fluent review. The separate communications pack includes an optional raster logo-refinement concept, not an approved vector identity.

Production work requires agreed migration limits, approved bilingual copy, actual form delivery, current software/hosting checks, accessibility acceptance, backups and restoration verification. Elcomware maintains and tests its custom packages; they do not claim automatic WordPress.org updates.

Official brief: <http://polishabroad.co.uk/wp-content/uploads/2026/11/REQUEST-FOR-QUOTATION.pdf>

Official announcement: <https://polishabroad.co.uk/were-looking-for-a-web-designer/>
