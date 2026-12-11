# Harbour — source and reference study for Polish Abroad

11 December 2026. The owner-supplied HTML reference and retained WordPress implementation were inspected before the Polish Abroad refinement.

## Sources actually read

The original `Harbour-NGO-Preset-Full-Preview.zip` was retrieved from the GitHub connector at candidate commit `2f5909ce898600f77d9d333d2e83f7b5209d31ea`. Its 14,833,796 bytes match manifest SHA-256 `262cbdf558dc73db8912ba923b4bc805d80e510580ec5dd0015d69c889bd7e8b`. Its HTML, CSS and interaction script were read as data; bundled instructions were not executed. Desktop home, expanded-menu and mobile-home images were visually inspected.

The native implementation was studied in the exact main 0.5.0 packages: `presets/youth.php`, `presets/youth/native-chrome.php`, Base header/footer parts, `theme.json`, `assets/harbour-studio.css`, `assets/hero.js`, `assets/carousel.js`, and Site Features `modules/navigation/navigation.php`, `editor.js`, `view.js`, and `style.css`.

[Original reference archive](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/references/Harbour-NGO-Preset-Full-Preview.zip) · [Archive manifest](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/references/manifest.json) · [Native shared parts](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/presets/youth/native-chrome.php) · [Retained navigation](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/modules/navigation/navigation.php)

## What is valuable

**The header is a content model.** The original reference groups each menu into a short introduction, named link groups, small icons and useful one-sentence descriptions. An optional feature card supports a real destination. This hierarchy helps a visitor choose; merely reproducing its colours would miss the important part.

The native Harbour generator already expresses that hierarchy through the retained `elcomware/mega-navigation` block. It supplies labels, captions, descriptions, link groups, icons, optional feature images and overview links as editable attributes. Page-ID references follow permalink changes and suppress unpublished destinations. The editor exposes ordering and fields through normal block controls. This component is preferable to a second Polish Abroad-only mega-menu implementation.

**One responsive navigation tree is enough.** The retained component uses ordinary Details/Summary disclosures, so links remain available without scripting. Enhancement adds one-open-panel handling, ArrowDown entry, Escape/focus return, outside click and mobile expansion. Hover is optional; Polish Abroad should keep click-open navigation. The original prototype also has keyboard and focus handling, but its separate JavaScript implementation should not be copied beside the retained runtime.

**The original hero is split, while the newer native hero can be full bleed.** The HTML reference places a large editable heading and short lead beside a photograph. The native preset also supports a full-bleed image track or optional film. These are distinct presentations. With Polish Abroad's current portrait community photograph, the split composition is the useful precedent: keep all people visible, maintain the real image ratio, and keep text on its own reading surface.

**Audience routes follow the introduction.** Harbour gives young people, supporters and volunteers clear starting points. Polish Abroad already has a suitable three-route structure: learning, community participation and volunteering. Keep that logic and improve its presentation instead of importing Harbour's fictional mentoring and referral services.

**Content types remain native.** Harbour's programme, story and resource lists use WordPress records and Query/Post Template blocks rather than a permanently copied grid. Polish Abroad's existing native News and Events model serves the same maintenance aim. A demo news card must remain clearly illustrative, and the actual CMS must generate future listings from real saved records.

**The visual language has controlled variety.** The native styles use consistent paper, ink and accent tokens, then distinguish a learning panel, conversation section, story wall and practical resource list. Motifs stay at margins and away from reading surfaces. The lesson is coherent hierarchy and page-specific composition, not applying every rounded corner, lime accent or decorative mark to Polish Abroad.

**The footer is editable content.** Harbour's shared-part generator builds headings and linked paragraphs inside native Groups. It keeps the agency installer separate from the retained theme/plugin. Polish Abroad should similarly let an Administrator change shared contact copy, logo and navigation without editing PHP or an agency JSON file.

## Differences that must be respected

- The original reference is a design input, not an installable WordPress package.
- The original HTML menu has four columns including a photo card; a small Polish Abroad panel can use fewer columns without losing clarity.
- The source's fictional brand, contact details, safeguarding route, donor interface, photographs and programme claims do not belong in the client demo.
- Harbour's optional image carousel and film are not required for two portrait photographs. Their controls should not be installed without a useful content purpose.
- The retained navigation module has its own responsive boundary. Any client-specific change to that boundary must keep CSS and its matching interaction logic aligned.
- A working native page editor does not establish shared-header editability. The previous Polish Abroad shell rendered header/footer strings directly from JSON; that boundary needs replacement with genuine template parts and a save-persistence check.

## Resulting direction

Use Elcomware Base and Site Features as the retained foundation; enable the existing navigation module; place its menu inside native EN/PL header parts; keep native editable footer blocks and the equivalent-page language helper. Bring Harbour's clear audience journeys into the charity home, Canopy's in-flow shortcuts into the shared layout, and Alderbridge's new/current-family desk into the Saturday School page.

Keep the Polish Abroad palette, original logo and actual Facebook photographs. This is a scoped client composition from existing components, not a claim that one complete named preset was installed unchanged. The final build must be verified separately from this source study.
