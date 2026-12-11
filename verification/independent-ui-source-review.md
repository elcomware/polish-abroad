# Independent UI source verification — Polish Abroad

Date: 11 December 2026. Reviewer: `/root/studio_audit/native_shell_qa`, separate from the Site authors. Method: `ui-consistency:verifying`, with its values and accessibility references. No Site files were changed by this reviewer, and no browser or native runtime was launched by this reviewer.

## Decision and scope

The bounded source review found **two concrete issues; both source fixes have now been inspected**. No additional source-level deviation is being raised for the reviewed Home and School compositions or shared shell. This is a source review, not a visual, interactive or WordPress editing pass.

The comparison was against `/workspace/scratch/5eee400842cb/research/preset-reuse-checklist.md`: the English and Polish Home bodies, the English and Polish School bodies, and the six shared native parts intended to frame all 24 content records. The six template files that mount those parts were also read; they are routing wrappers, not six additional content pages. The other 20 page bodies were outside this focused review. The final anonymous 24-page export and its stylesheet cache were still pending when this report was written.

The parent reported the next native run against bundle `a3916c8fe05dfd7b5048c38ed1b878a118634b2d0e3ad756bedcce155c7279c8`. That run's result is **pending**, and is not inferred from source inspection.

## Resolved findings

### 1. Shortcut links and keyboard focus inherited dark-footer colors

**Where:** `/workspace/sites/polish-abroad-concept/dist/assets/site.css`, the `.site-footer a` rule; and `/workspace/sites/polish-abroad-concept/dist/assets/preset-shell.css`, the new `.pa-shortcuts` panel and footer focus/hover rules. The shared panel is present in both `wordpress/polish-abroad-demo/parts/footer-en.html` and `footer-pl.html`.

The four links inside the white shortcuts panel inherited `color:white` from `.site-footer a`, while `.pa-shared-footer a:hover` kept them white on hover. The footer-wide focus color was white as well. This differed from the agreed PA dark text on light surfaces and made the link text white on white, a **1.00:1** ratio. This affected both languages and every page mounting the shared footer.

**Inspected source fix:** `preset-shell.css` now contains:

```css
.pa-shared-footer .pa-shortcut-links a{color:var(--ink)}
.pa-shared-footer .pa-shortcut-links a:hover{color:var(--red)}
.pa-shared-footer .pa-shortcuts :focus-visible{
  outline:3px solid var(--red);
  outline-offset:4px
}
```

These selectors outrank the generic dark-footer rules. The resolved PA tokens give ink on white **13.48:1** and red on white **7.18:1**, calculated with the WCAG relative-luminance formula. The token values come from the existing `site.css` palette. These values clear WCAG 2.2 AA's 4.5:1 normal-text and 3:1 non-text thresholds used for this accessible-site review. Actual keyboard focus visibility and any overlapping hit areas remain browser checks.

### 2. Home icons no longer matched the existing HTML-block seed wrapper

**Where:** `/workspace/sites/polish-abroad-concept/dist/assets/site-content.json`, all three Home `.path-card` icons in each language; and `/workspace/sites/polish-abroad-concept/wordpress/seed-demo.php`, the inline icon transformation.

The newly authored icons begin `<span class="card-icon" aria-hidden="true">`. The older seed expression matched only `<span class="card-icon">`, so it would not wrap the new icons in explicit `core/html` child blocks. This left an editor-serialization risk inside otherwise native groups. Frontend-valid HTML alone did not establish that those groups would reopen cleanly in Gutenberg.

**Inspected source fix:** the seed expression now accepts opening-tag attributes:

```php
$content=preg_replace(
    '/(<span class="card-icon"[^>]*>.*?<\/span>)/s',
    '<!-- wp:html -->$1<!-- /wp:html -->',
    $content
)??$content;
```

The focused native harness now requires three stored `.card-icon` spans in each Home language and proves that each is enclosed by explicit `wp:html` block comments. That assertion's execution is pending with the parent. Actual Home block-editor rendering, absence of recovery warnings, and visual icon placement still require the browser.

## Remaining verification boundaries

The current source contains one retained Mega Navigation tree, real native template-part mounting, the existing language resolution helper, native Site Logo controls, and the retained School desk/back-to-top scripts. Their presence is not a substitute for the pending behaviors below.

| Region or state | What remains to be checked in the rendered page |
| --- | --- |
| Navigation at the 700px boundary | Open and closed states at 700px and 701px; one usable tree; button state; Escape returning focus; click-away and keyboard exit; long Polish labels; no overflow or overlapping controls. |
| Sticky header and WordPress toolbar | Utility band scrolls away; principal header remains sticky; 32px desktop / 46px toolbar offsets around the 782px breakpoint; behavior at 600px with WordPress's absolute mobile admin bar; no obscured focus target. |
| Home editor and typography | Reopen both Home pages without block-recovery warnings; icons remain visible; edit and save a neighboring heading/paragraph; confirm the final H1 appears as Georgia regular 400 and that the photo remains complete. |
| School desk | Actual initial tab state; switching, arrow keys, Home/End and focus; both language labels; useful `#learning`, `#joining`, `#parents` targets; meaningful no-JavaScript fallback. |
| Shortcut panel and footer | Fixed text/focus colors in the computed cascade; initial open state, collapse/reopen; readable link focus; no footer or top-link overlap. |
| Back to top | Visibility threshold, scrolling and focus restoration to `#canopy-top`; reduced-motion behavior. |
| Native ownership | The parent HTTP run must confirm template-part and logo edits persist and affect the frontend, editor write denial, page-ID slug following, unpublished-link exclusion, and clean restorations. |
| Static/native parity | Inspect the newly exported anonymous documents after the static rebuild, including all linked frontend CSS and retained inline styles. The previous static rendering does not prove the new native shell. |

**Accessibility subjects are separate.** Contrast was resolved for the reported shortcut conflict; other computed cascade pairings are not a complete audit. Focus and keyboard behaviors were read in the retained source but not exercised. The Home/School body fields have no forms; form validation was not part of this focused review. Authored image alternatives were read, but photographic crop and visibility were not visually assessed here. Target minima written in CSS were read; rendered target size and obstruction were not measured. Heading, landmark and language source structures were reviewed, while runtime accessibility-tree output and unavailable-language states remain untested. The other WCAG criteria were not checked, so this report does not establish conformance.

There is no `DESIGN.md` in the Site project search. The applicable values came from the PA child theme's `theme.json`, `site.css`, the scoped refinement styles, and the retained navigation component. Studio presets were treated as alternatives, not as a cross-theme majority. No calibration copy or calibration path was opened. The dispatcher owns reporting the separate calibration proof and its limits.

## Review cost

Four page bodies were compared as a set: Home EN/PL and School EN/PL. The shared source includes six parts and six mounting templates. **33 unique project source files** were opened, plus the supplied checklist and the verification skill references. There were **five bounded project-file searches** for this source review, plus two focused reads selecting content records from the canonical JSON; those counts exclude the separate harness debugging and official WordPress permission lookup. No additional reviewer took part in this bounded source pass. All four reviewed page bodies remain parked for the explicit rendered checks above; no full-page visual pass is claimed.
