# Canopy Commons — implementation audit for Polish Abroad

11 December 2026. Read-only source study; no Site or deliverable changes.

## Source boundary

Main baseline: `9c268a9c4f448c6b89cc03110a240ba5cfc83870`, Studio/Base/Features 0.5.0. Source was read from the exact packaged artifact already used for the native demo. The repository verification agent separately confirmed main still points there.

Also inspected candidate `2f5909ce898600f77d9d333d2e83f7b5209d31ea`, branch `validation/studio-setup-workspace-20261210`, reported by the verification agent as **0.5.1-rc.13, unmerged**, not a verified 0.5.2 release. Direct GitHub reads checked its `presets/canopy.php`, `packages/base-theme/styles/canopy.css`, `packages/base-theme/assets/hero-motion.js` and `docs/studio-preset-presentation-controls.md`. Candidate findings below are separate from main; nothing was adopted.

Canonical paths below are repository paths. Main files are copied under `research/preset-code-audit/elcomware-studio/` for preset/import code and `research/studio-runtime/elcomware-base/` for Base. Candidate copies are under `research/preset-code-audit/candidate-2f5909c/`.

The packaged desktop/mobile Canopy previews were extracted and visually inspected at `research/preset-code-audit/canopy-reference-desktop.jpg` and `canopy-reference-mobile.jpg`. They illustrate the older main design, including its floating desktop rail. They are not fresh live-browser tests of the candidate.

## Main conclusion

Canopy supplies a stronger CMS model than the current Polish Abroad demonstration header. It builds **native block template parts, native Navigation/Submenu blocks, editable content blocks and ordinary Media Library images**, then leaves them owned by the site. Reuse that composition and its responsive rules. Keep Polish Abroad’s identity, approved information and real photographs. Do not import Canopy’s fictional conservation catalogue to obtain its header.

### 1. Native ownership is implemented, not just described

`presets/canopy.php:84–117` builds `core/group`, `core/heading`, `core/paragraph` and `core/image` through `get_comment_delimited_block_content`. The image block has an attachment ID and editable alternative text. The block tree is saved, rather than rendered forever from an agency JSON file.

`presets/canopy/definition.php:6–10` registers separate catalogue, content, asset and presentation providers. `presets/canopy.php:470–518` creates header/footer block markup. `includes/import.php:258–286` writes `wp_template_part` records; it compares ownership/source hashes and preserves parts with client edits, directing later menu changes to the Site Editor.

`packages/base-theme/templates/canopy-page.html:1–8` uses a real `core/template-part` for header and footer around `core/post-content`. Project and article templates use the same structure. The static `parts/canopy-header.html` file is only a minimal fallback; looking only at that file would miss the installed navigation.

**PA adaptation:** use real `core/template-part` references and editable Header/Footer block trees. Administrators manage these site-wide parts; ordinary Editors continue to manage page/news/event content. Do not grant theme settings privileges merely to make the Editor menu look richer.

### 2. Header, utility bar and dropdowns

`presets/canopy.php:481–510` composes a narrow utility row, brand, four navigation groups and one direct action. Navigation groups are made from real URLs. Empty groups disappear; a single destination becomes a direct link; multiple destinations become `core/navigation-submenu`. The enclosing `core/navigation` sets `overlayMenu: mobile`, `ariaLabel: Main navigation` and `openSubmenusOnClick: true`.

`styles/canopy.css:99–120` supplies the visual structure. `:121–127` changes layout at **53rem**: the primary navigation becomes the core mobile overlay, the action remains beside the brand and the menu trigger comes last. `:128–145` turns the desktop submenu into a header-width **three-column panel** beneath the masthead. The code does not create a second custom mobile navigation list.

The clickable menu items and open/close controls have **2.75rem minimum dimensions** (`:113–118`), with visible focus rules (`:120,162–164`). These are source-level affordances; actual Tab/Escape/focus behaviour still requires a browser check after PA integration. The JavaScript interaction is delegated to WordPress Navigation, not a Canopy-specific dropdown script.

`styles/canopy.css:147` makes the whole header sticky at block-start zero. It does not implement a shrinking or hide-on-scroll masthead. It also does not explicitly compensate for the logged-in WordPress toolbar; the PA adaptation should test/add the appropriate toolbar offset.

**PA adaptation:** retain a short utility row with a real contact route and a concise organisation descriptor. Use the approved logo through `core/site-logo`. Group existing pages only, for example About, Our work and School; keep News/Events/Get involved/Contact as direct items where that is simpler. A subgroup should earn its place through multiple useful destinations. Use two columns for small groups instead of copying a three-column conservation menu with empty space. The primary action can be Contact or Get involved; do not invent a donation or booking service.

Canopy’s generated links use `kind: custom` (`presets/canopy.php:498`). For PA, prefer native page-ID navigation links where possible; Harbour already demonstrates that conversion in `presets/youth/native-chrome.php:71–74`. This reduces dependence on fixed URL strings when slugs change.

### 3. Hero and editorial openings

`presets/canopy.php:130–148` creates the homepage hero from a normal image, editable H1, paragraph, action and a source-credit plate. The heading is not baked into imagery. Its current home H1 is nevertheless literal Canopy copy in the generator: do not call that helper unchanged and expect a supplied PA title to replace it.

`styles/canopy.css:21–67` supplies full-width image positioning, layered gradients, responsive typography and different photo focal positions. Breakpoints at **37rem** and **53.01rem** change hero height and heading scale. A short intro strip follows the hero and stacks at narrow widths (`:42–58`). The examined mobile reference retains the useful action and coherent reading order.

`presets/canopy.php:160–171` supplies a quieter interior opening: breadcrumb, label, H1, lead and editable image/featured-image fallback. Its responsive image-and-text row stacks below **46rem** (`styles/canopy.css:227–233`).

**PA adaptation:** borrow the hierarchy, readable lead, one primary action and purposeful transition into content. Keep actual face-containing portrait photographs in a natural-aspect image panel. Canopy’s landscape `object-fit: cover` and large overlay H1 should not be imposed on the supplied portrait group photograph; that could crop people or cover faces. Use the interior opening for School and other information pages, with headings and information blocks editable in WordPress. No slideshow or background film is required by the current photo set.

### 4. Shortcut rail: the candidate improves on main

Main `presets/canopy.php:471–478` creates a native `core/details` containing real links to Projects, Library and Support. `styles/canopy.css:152–168` keeps it in document flow on smaller screens but fixes it to the right at **75rem**, with a vertical closed summary. The old desktop preview visibly shows that floating tab.

The inspected candidate changes exactly this behaviour: `presets/canopy.php:477–478` adds `showContent: true` and the HTML `open` attribute. Candidate `styles/canopy.css` removes the entire old `@media(min-width:75rem)` fixed-position rule. The new rail stays in flow at every width. Its documentation explicitly explains this as avoiding coverage of article links/text and preserving client-edited parts.

**PA adaptation:** follow the newer in-flow, initially open Details pattern if shortcuts add genuine value. A small “Useful links” group near the footer could contain School enquiries, Events and Get involved, using existing destinations. Do not recreate the old floating right-side tab just because it appears in the screenshot. Do not add a rail at all if it only duplicates a short footer.

### 5. Back to top is a small progressive enhancement

`templates/canopy-page.html:1–3` creates `#canopy-top` with `tabindex=-1`. `presets/canopy.php:479–480` uses an ordinary anchor. `assets/back-to-top.js:4–14` only activates for real targets, hides the control before **220px** scroll and moves keyboard focus to the target on activation. The link still works without that script. Safe-area offsets and a minimum target size are in `styles/canopy.css:154–161`; mobile footer padding prevents the fixed control overlapping its last content (`:169–172`).

**PA adaptation:** reuse the algorithm with a PA selector and a focusable target. The existing helper only selects Canopy/Alderbridge classes, so renaming the markup without updating the selector would silently lose enhancement. No elaborate new scroll widget is needed.

### 6. Language controls are a retained runtime feature

`packages/base-theme/functions.php:209–265` attaches the shared language navigation to recognised header template parts. It obtains actual equivalent routes, uses registered language labels, `hreflang`, current-page state, direction-isolating `bdi`, explicit unavailable states and labelled language-home fallbacks. The two-language direct-alternate mode is used only when both choices are actual equivalents. The generic Canopy header uses the ordinary full list, not that compact hotel/architecture shortcut.

`packages/site-features/modules/localization/routing.php:392–410` establishes those peer/fallback distinctions. Polish can use the existing site-owned registry; adding a flag or changing a label alone does not produce translated navigation or page peers.

**PA adaptation:** keep one visible English/Polski control linked to the exact counterpart page, with a truthful unavailable state. Select actual EN/PL header/footer template parts before normal WordPress rendering so database overrides remain effective. A new `pa-header` name is not automatically recognised by the Base hook’s fixed slug list; integrate explicitly or use a supported header slot. Canopy’s imported English menu labels do not translate themselves.

### 7. Footer and content patterns

`presets/canopy.php:511–516` builds footer identity and three topic columns from native headings/paragraph links. `styles/canopy.css:149–150` uses auto-fit columns with a 12rem minimum that can still shrink to the available width. Links are generated only when a target exists (`presets/canopy.php:99–106`).

For PA, retain real contact information, approved social destinations, About/School/Projects/News/Events and the scoped Privacy/Accessibility pages. The source’s fiction notice, conservation headings, site-title treatment and funding labels are not transferable content.

`presets/canopy.php:287–300` uses a native Query/Post Template/Title/Excerpt/Pagination/No-results block tree, rather than a permanently copied list of stories. Reuse that pattern for PA news. Its categories and query IDs need PA-specific values and language filtering. Canopy’s atlas is explicitly schematic (`:303–329`): use its clear destination-list idea if useful, not the fictional map or extra resource pages. Its gallery uses editable images and real full-image links (`presets/canopy/gallery.php:53–71`); a gallery should only be introduced when approved content and the scoped use case justify it.

### 8. Candidate motion controls are optional, not a reason to animate PA

Candidate `assets/hero-motion.js:4–39` checks reduced motion, data saving, slow connections, document visibility and intersection visibility, while allowing an explicit visitor choice. Candidate `docs/studio-preset-presentation-controls.md` describes Pause/Play and a still single-photo state. Canopy’s default remains one photograph. There is no reason to load motion UI for the present PA single-photo hero.

## Concrete limitation in the current PA demo

`/workspace/sites/polish-abroad-concept/wordpress/polish-abroad-demo/functions.php:48–78` reads header/footer strings from `assets/site-content.json`, then registers render-only `polish-abroad/site-header` and `site-footer` blocks. The raw `parts/header-en.html` has duplicated desktop/mobile anchor lists and a custom toggle. `templates/page.html:1,5` references those custom blocks.

That can render a working bilingual preview, but it bypasses native `wp_template_part` overrides. Updating a header in the Site Editor cannot own what the renderer continues loading from JSON. Fix this boundary before claiming volunteer/administrator ownership of global menus and footers.

## Recommended implementation order after the study

1. Replace render-only header/footer blocks with real native parts and a core Navigation tree; preserve the approved logo, routes and EN/PL peer data.
2. Adapt Canopy’s compact sticky utility/header structure, appropriate submenu layout and core mobile overlay. Add the logged-in toolbar offset and visible language control.
3. Keep native body editing; apply Canopy’s hero/interior hierarchy to the approved PA content without destructive image crops or new functions.
4. Use a native footer; choose the candidate’s in-flow Details shortcuts only if useful, and the small focus-restoring top link.
5. Verify exact route targets, edit/save persistence of menus/footer, keyboard menu behaviour, focus return, narrow screens, long Polish labels, admin-toolbar state and image framing. These checks resolve the actual risks identified here; the audit itself is not a new accessibility conformance claim.

## Appendix — actual Canopy Rev4 HTML reference, inspected 11 December 2026

This appendix extends the runtime study above after the original design-reference directory was supplied. **The earlier sections describe the WordPress implementation, not the complete original HTML design.** The original contains richer menu hierarchy and different mobile/rail behaviour. Those differences matter when deciding what to reuse. The revised implementation choice below supersedes the earlier suggestion to rely only on Canopy's flattened core Navigation panels.

### Source and evidence boundary

The authenticated GitHub connector retrieved `references/Canopy-Commons-Preset-Full-Preview-Rev4.zip` at immutable candidate commit `2f5909ce898600f77d9d333d2e83f7b5209d31ea`. Its 20,898,025 bytes and SHA256 `64a5caf98ba7fa9ee7f4b53c7d19274a6cd4c27a9e3d339103c90c482199dd47` match `references/manifest.json`. The archive is original HTML/design material, not a WordPress installer.

Repository source: [Canopy Rev4 ZIP at the inspected commit](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/references/Canopy-Commons-Preset-Full-Preview-Rev4.zip). Local archive: `/workspace/scratch/5eee400842cb/research/preset-code-audit/Canopy-Commons-Preset-Full-Preview-Rev4.zip`.

The unchanged text files inspected inside the archive are `preview/index.html`, `preview/style.css`, `preview/site.js`, plus representative `preview/projects.html` and `preview/contact.html`. They are extracted under `/workspace/scratch/5eee400842cb/research/preset-code-audit/canopy-reference-html/`. The homepage has eight long source lines, so element/class names are supplied alongside its line references. No archive scripts were executed and this appendix does not claim a fresh rendered-browser verification of that HTML.

The retained `packages/site-features/modules/navigation/{navigation.php,editor.js,view.js,style.css}` were also fetched at the same candidate commit. All four match the already inspected main implementation after ignoring final-newline differences. Thus the component capabilities described below are verified in both audited versions. The candidate remains **0.5.1-rc.13, unmerged**, rather than an established 0.5.2 release.

### What the original header actually contains

`preview/index.html:1` places `.topnote` **before** `.site-header`. Only the main header becomes sticky (`preview/style.css:77`). The small utility strip scrolls away; there is no hide-on-scroll or shrinking-header script. The native Canopy port instead nests the utility strip inside its sticky whole header. For PA, the original separation is a useful way to preserve a compact persistent masthead while keeping contact/organisation context at the top.

The original desktop menu is not merely a broad list of links. Each of the four navigation groups has a disclosure button and a separately labelled `.mega` panel containing:

- A `.mega-lead` with a small category label, a strong headline, a short explanation and a distinct link to the section landing page.
- Two `.mega-group` columns with section headings. Individual links have a decorative icon, a title, a short description and a directional cue.
- A `.mega-feature` with a photograph and featured destination, shown only when the viewport has room.

The desktop grid has three tracks at 850px: lead, first link group, second link group (`preview/style.css:42–51`). At 1120px, the feature image creates the fourth track (`:52`). The feature is not essential navigation and disappears before the main content becomes cramped. This is the transferable lesson: change the information density to fit the viewport while retaining useful destination descriptions.

By comparison, `presets/canopy.php:481–510` installs plain `core/navigation-submenu` links and `styles/canopy.css:128–145` distributes them into three columns. It does **not** reproduce the reference's lead, named groups, link descriptions and feature-image card. Calling that a faithful rich-menu port would overstate what is implemented.

### Actual disclosure and mobile behaviour

The original has one navigation list, not separately maintained desktop and mobile copies. `preview/site.js:1–53` uses a **max-width 849px** query and `aria-expanded`/`aria-controls` on real buttons. Clicking toggles the chosen panel and closes the previous one. Arrow Down opens a panel and focuses its first link (`:34–39`). Escape closes the submenu and returns focus to its trigger; a subsequent Escape closes the mobile expansion and restores its toggle (`:43–47`). Outside clicks close the open state, focus moving outside the header closes a desktop panel, and crossing the breakpoint resets it (`:48–53`).

On mobile, the menu expands **in normal header flow**. It is not a modal overlay and the source does not implement a modal focus trap. The main menu itself becomes a bounded scroll region, `max-height:calc(100dvh - 100px)`, with contained overscroll (`preview/style.css:82`). Desktop panels separately cap their height against the viewport (`:83`). The lead headline/paragraph and feature image are hidden on narrow screens, while link descriptions remain (`:14`). A `noscript` fallback supplies four simple navigation links (`preview/index.html:1`).

The native core Navigation version takes a different route: WordPress mobile overlay behaviour at 53rem. Both can be valid implementations, but they should not be described as the same interaction. For PA, select one retained navigation model and test it; do not combine the reference's 849px script, a 53rem layout and the existing PA custom toggle.

### Existing editable component that can preserve the rich hierarchy

The retained **`elcomware/mega-navigation`** block already models most of the original reference's rich menu content. It is a concrete reuse candidate, rather than a reason to write another bespoke navigation system.

| Reference need | Verified retained implementation |
| --- | --- |
| Landing-page lead and introduction | `navigation/navigation.php:95–99` renders label, caption, description and overview link. |
| Named link groups | `navigation.php:93–105` groups entries, renders group headings and associates their lists with heading IDs. |
| Icons, names and explanations | `navigation.php:109–112` renders optional decorative SVGs and item descriptions. |
| Optional feature photograph | `navigation.php:67–79` supports a Media Library attachment, alt text, destination, title and description. |
| Direct item when no submenu is needed | `navigation.php:87–91` renders a normal anchor. Empty/invalid destinations are filtered. |
| Administrator ownership | `navigation/editor.js:63–92` exposes menu mode, heading, description, column count, link group/description and feature fields, including MediaUpload. |
| Progressive disclosure | `navigation.php:117–121` uses native HTML `details`/`summary` panels and an enhanced mobile button. |
| Keyboard and pointer enhancement | `navigation/view.js:11–75` supplies close/focus return, Arrow Down, Escape, outside-click, focus-out and breakpoint reset. Hover opening is optional, defaults off and requires a mouse/fine-hover context. |

These paths are relative to `packages/site-features/modules/`. The block is retained in the lightweight runtime; the Studio installer is not required merely to render it. This is a native registered WordPress block with editable structured attributes, not `core/navigation`; that distinction should remain clear in technical claims.

There are integration boundaries. The retained component currently uses **700px**, both in `navigation/view.js:8` and `navigation/style.css:53–54`, while the original Canopy reference uses 849px. Its richer feature card remains a compact horizontal card on mobile, whereas the reference hides it. Its panels position relative to a masthead only when the expected host classes are present (`style.css:49–51`). A PA adaptation must deliberately align those behaviours, either by retaining the tested 700px component contract and fitting the masthead to it, or by making one scoped, coordinated CSS/JS breakpoint change. Merely pasting Canopy's wider breakpoint CSS would create mismatched menu state.

For PA's smaller sitemap, use the component selectively: one or two genuine groups such as “About” and “Our work”, with short explanations, and direct School/News/Events/Contact items as appropriate. Use only existing destinations and approved feature photos. A four-column mega-panel for every item would add empty space and maintenance work. Store the block in a real editable Header template part, retain a core Navigation fallback where the established preset pattern provides it, and verify persistence after an administrator edits it.

### Hero: the source is a single photograph with editorial hierarchy

`preview/index.html:2–5` contains a single ordinary `img`, a text H1 with intentional line breaks/emphasis, one lead paragraph and one action. There is no video, carousel or autoplay attribute. `preview/style.css:62–76` builds the visual character through image focal positioning, layered left-to-right gradients, responsive height and type scale. At 600px and 850px the image focal point and heading scale change; the intermediate desktop band receives an additional contrast gradient. The headline remains real text.

The original `.land-credit` consists of decorative location/category text marked `aria-hidden`, not a source-licensing credit. The native port's explicit photo-credit plate is a separate improvement. Neither should be treated as evidence of permission for PA imagery. The bundled original font files also do not automatically become approved PA production assets.

For PA, reuse the spacing, legible title/lead, single clear action and editorial transition below the hero. Keep the actual community photograph whole when faces reach the image edges, using a natural-aspect image panel rather than importing Canopy's landscape cover crop. Use the quiet interior image-and-heading pattern on School and About. A motion system would not help the present single-photo content.

### Rail and back-to-top: three materially different implementations

The original reference has **one** hidden `.quick-rail` aside containing Projects/Give shortcuts **and** the Top anchor (`preview/index.html:6–8`). It is not a Details disclosure. `preview/site.js:89–99` reveals the whole aside only after **480px** scroll, respects reduced motion when scrolling up and focuses the brand link after activation.

The final CSS overrides matter: `preview/style.css:207–219` move that shared aside to approximately mid-screen at desktop widths of 850px and above. Shortcuts are hidden until **1440px** after all later overrides are applied; smaller desktop viewports show only the top control at mid-screen. Mobile retains the bottom-corner top control. The earlier bottom-right declaration at `:84–88` is not the final desktop behaviour.

This differs from main WordPress Canopy's collapsible `core/details` shortcut rail plus a separate back-to-top control appearing at **220px**. It differs again from the candidate's deliberately **in-flow, initially open** Details shortcuts, with the independent corner control retained. The earlier runtime findings remain valid, but they must not be mistaken for the original HTML behaviour.

For PA, prefer the candidate's in-flow useful-links group if there is a real need, plus the retained focus-restoring corner top link. Recreating the original fixed rail's late override stack and coupling of shortcuts/top would add obstruction risk and unnecessary maintenance. If visual fidelity to the original rail is desired, it must be treated as a conscious new adaptation, not an already identical reusable component.

### Language and editing remain WordPress concerns

The inspected original homepage is `html lang="en"` and contains no language switcher or `hreflang`. It offers no evidence of bilingual routing or translated menu ownership. PA should therefore keep the retained Site Features localisation model and exact EN/PL counterpart links described earlier. Each language's actual menu labels and content must be editable and approved; the HTML reference cannot supply them.

The original files are static HTML. Their visual completeness does not solve the current PA demo's render-only header/footer limitation. Real `core/template-part` ownership and a retained editable navigation block remain the first implementation boundary to fix. Page content can remain the native block content already demonstrated.

### Revised reuse decision

Use **the original Canopy reference for hierarchy, compact persistent masthead, responsive content density and editorial page rhythm**; use **the existing retained mega-navigation block** where PA needs rich grouped navigation; retain ordinary core links for simple destinations. Use native template parts and PA's actual bilingual route data throughout. Keep the candidate's simpler in-flow shortcut choice and the single-photo image treatment appropriate to the supplied people photography.

This is reuse of already implemented components with scoped styling and content adaptation. It does not require copying Canopy's conservation taxonomy, donation preview, resource catalogue, sample map, fictional metrics, placeholder forms, full page inventory or original font/photo files. No Site, proposal or public output files were changed during this study.
