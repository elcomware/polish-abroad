# Verification receipt — 11 December 2026

## Current native bundle — shared frame, photography and preset refinement

| Item | Verified value |
| --- | --- |
| Bundle | `dist/demo/wordpress-playground.zip` |
| SHA-256 | `a3916c8fe05dfd7b5048c38ed1b878a118634b2d0e3ad756bedcce155c7279c8` |
| Size | 1,313,270 bytes |
| Requested runtime | WordPress 7.2 / PHP 8.3 |
| Retained packages | Elcomware Base 0.5.0; Elcomware Site Features 0.5.0 |
| Focused native result | 86 checks passed; no failed check |
| Clean frontend export | 24 restored anonymous documents, 1,234,245 bytes |
| Export SHA-256 | `14f9e4dbda00eadf579db8bcd0752831c20fedfdb5f0575193a23f960084fff6` |

Source receipt: `verification/native-shell-wordpress-receipt.json` in this repository. Its isolated fixture added only a metadata-export step; the installed theme/plugin resource bytes match the distributable bundle.

The four focused public routes were Home and Saturday School in English and Polish. The checks establish:

- Both real account logins; Administrator settings access; Editor page/event access with settings, plugins, user creation and shared-template writes denied.
- Correct `en-GB`/`pl-PL` output, one retained navigation tree, native Site Logo and exact language counterpart links.
- Three explicitly wrapped native HTML icon blocks in each stored Home page.
- Native English/Polish header/footer/review-band parts; an actual saved English header edit appears publicly without replacing the Polish header.
- A native footer-copy edit and Site Logo selection persist and change anonymous frontend output.
- Page-ID destinations follow a school permalink change; the parent-information link preserves `#parents`; unpublished school destinations are excluded.
- All five isolated mutations were restored successfully. The source bundle stayed unchanged throughout the run.

The 24-page export was collected after restoration with no logged-in cookie or admin toolbar. It is a clean render artifact, **not a separate set of 24 behavioral tests**. Its six unique frontend stylesheet links were covered by the explicit asset map/theme prefix, so no additional CSS file was downloaded. Native inline style elements must remain in the static compilation.

## Independent source review

A reviewer separate from the implementation authors inspected the shared frame and both Home/School language compositions against the agreed preset checklist. Two concrete findings were fixed and the fixes inspected: white-on-white shortcut links/focus inherited from the dark footer; and refined Home SVG spans missing the seed's native HTML-block wrapper. The source review raised no further deviation within that scope. It does not substitute for rendered layout or keyboard testing.

The earlier reviewer-calibration exercise successfully caught a deliberately planted H1 font-weight change in an isolated temporary worktree. That demonstrates the review process caught that known mismatch, not broad visual or accessibility compliance.

## Current managed-browser evidence

The current browser-local WordPress instance opened as **Demonstration Administrator**. The active child theme and native Site Editor were inspected. `Patterns → Header → Header — English` exposes native Site Logo, Elcomware Mega Navigation and the bilingual counterpart control. The Mega Navigation inspector exposes the navigation label, panel labels/descriptions, groups, page destinations, icons and item ordering. Screenshots were captured for the Administrator dashboard and Site Editor.

The native HTML was compiled into 24 static content routes, preserving all 15 inline Home style blocks and six linked stylesheets in source order. Managed-browser observations are recorded in `verification/final-browser-visual-receipt.json`:

- Desktop English/Polish Home and Polish School were inspected without observed document overflow; H1 font weight remained 400 and full source photographs were retained.
- The expanded Community menu was inspected; Escape closed it and restored focus to Community.
- ArrowRight switched the Polish School desk to Current families, leaving one tabpanel visible.
- A School anchor navigated within the page; the header remained sticky at top 0; Back to top restored focus to `canopy-top`.
- The corrected Useful links panel computed as ink `rgb(24,50,59)` on white.
- English/Polish 390px frames, mobile menu/nested disclosure and Escape were checked with one navigation tree and no horizontal overflow.
- At 700px the mobile button appeared; at 701px the desktop row appeared, with no stale open panel or overflow. The Polish tablet row was inspected.

The final static link receipt covers 27 HTML documents including the review/demo support routes: **1,007 local URL targets resolved, zero missing**. This is a link-resolution check, not a behavioral assertion for every route.

The real WordPress frontend was visually compared with the static preview: the shared frame, welcome/photo and body composition matched, with the expected admin toolbar when signed in. The native Home block editor reopened with three Custom HTML icon blocks and native headings, paragraphs, image, buttons and Groups, without an invalid-block or recovery prompt.

The matching public version was deployed successfully on 11 December 2026 at `https://polish-abroad-elcomware-concept.sumelong.chatgpt.site`. Its public review page, updated Home and rich menu were inspected. A fresh public Editor launch reached the actual WordPress dashboard with Pages, Posts, Media and Events; Plugins, Users, Settings and Appearance were absent. The final publication fields and observation are in `verification/final-browser-visual-receipt.json`. The specific 600px/782px authenticated WordPress toolbar boundaries have not been independently browser-verified; the source review and HTTP checks do not establish them. The responsive frame is not a physical-phone test.

## Retained earlier receipts

| Earlier bundle | Evidence and limitation |
| --- | --- |
| `93e1b8885324d2a6e28c07314cad7ed2e8fc794a8fed337090b81b07bc44c0c5` | 77 native checks on the pre-photo functional build: content persistence, event metadata/draft privacy, roles, language links, safe demo forms and seed cleanup. This suite was not rerun in full against the current bundle. |
| `1b5215018bdd560a5c91deb80aa25c7348f4767e6c750b31eee20d7ad576928c` | 49 photo-specific checks on four updated EN/PL Home/School routes: exact original JPEG delivery, descriptions, language tags, Facebook credit and old-illustration removal. This is the earlier photo-only build. |

Earlier browser evidence covers both dashboards, a valid native About-page editor, English/Polish design views and a 390 CSS-pixel frame. Its 731-link static check belongs to that earlier revision. These results are retained for provenance and are not relabelled as final-bundle tests.

## Release status and limits

The user authorised public review by link, and the matching final Site version 2 was published successfully from source commit `b9fd69490261d9a5d698024a29e423683233ae90`. The public review and public Editor dashboard were verified after deployment. The user subsequently authorised this public GitHub checkpoint. No email has been sent.

This is a disposable proposal demonstration. Browser instances are isolated and reset on reload. Production hosting, persistent shared editing, fluent Polish approval, email delivery, full accessibility acceptance, consent configuration and backup/restoration testing remain implementation and acceptance work. The demo must not receive actual personal information or enquiries.
