# Polish Abroad native header/footer editability audit — 11 December 2026

Read-only source audit. No Site files were changed and no new runtime/browser tests were run.

## Verdict

The current demonstration proves native page/news/event editing. It does not yet provide normal client editing of shared headers, menus, logo or footer copy.

Both `polish-abroad/site-header` and `polish-abroad/site-footer` render packaged HTML rather than editable WordPress template-part records. Even an Administrator changing a similarly named Site Editor template part would not change the source read by these callbacks. This is a concrete CMS gap to fix before describing all website regions as client-editable.

## Exact current implementation

Site checkout: `/workspace/sites/polish-abroad-concept`.

- `wordpress/polish-abroad-demo/functions.php`: `pa_demo_site_part()` reads the `templates` map in `assets/site-content.json`. It falls back to reading `parts/header-en.html`, `header-pl.html`, `footer-en.html` or `footer-pl.html` directly from disk. It rewrites URLs and the exact language peer, but never reads a saved `wp_template_part` or `wp_navigation` record.
- The same file registers the two dynamic blocks without editable attributes, with HTML editing and insertion disabled.
- `wordpress/polish-abroad-content/editor.js` supplies placeholder-only editors for those blocks. There are no link, label, ordering, logo or footer controls.
- `wordpress/polish-abroad-demo/templates/*.html` insert those custom header/footer blocks rather than `core/template-part`.
- The files under `wordpress/polish-abroad-demo/parts/` contain raw HTML snippets, not a native block tree suitable for granular editing. Their filenames do not make them the rendered WordPress source of truth.
- `wordpress/setup-demo.php` enables only localization and icons. The retained navigation module is installed but disabled.
- The child theme removes the parent enqueue and editor asset callbacks. Inserting preset markup alone therefore does not restore the preset's tested styling or all its editor controls.

The earlier 77 native functional checks tested content editing, roles, events and routes. They did not test shared header/menu editing, and should not be used as evidence for that capability.

## Relevant retained preset architecture

Source baseline: main `9c268a9c4f448c6b89cc03110a240ba5cfc83870`, components version 0.5.0.

1. Base's `parts/header.html`, `header-simple.html`, `header-utility.html` and `preset-header.html` contain native `core/navigation` in ordinary Group blocks. Native template parts are the intended editing boundary.
2. The optional `elcomware/mega-navigation` block is genuinely editable. Its `menu`, `label` and `hover` attributes are edited in the block inspector. It supports direct links, groups, panel descriptions, ordering, icons and optional featured links. The current Polish Abroad placeholder is not this block.
3. The enhanced block's render path resolves seeded `postId` links through the current published WordPress record, so linked slugs can change without hardcoded path edits. Its editor clears that record binding when a user deliberately replaces the URL.
4. Base hides its `ec-native-nav` fallback only after the enhanced block has actually rendered useful navigation. Merely enabling the module is not enough.
5. The retained Base language switcher already consumes exact language-equivalent URLs and registry labels. Reuse that logic instead of storing static counterpart URLs.
6. Base's automatic localized template-part selection recognizes specific preset slugs. It will not automatically select arbitrary new `polish-abroad-header-pl` names. A client-specific selector must be explicit, small, and use native template-part resolution rather than reading files directly.

Exact sources:

- https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/base-theme/parts/header.html
- https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/base-theme/functions.php
- https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/modules/navigation/navigation.php
- https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/modules/navigation/editor.js

## Proposed correction for root review

### Native ownership

Replace the whole-header/footer dynamic blocks with real `core/template-part` blocks. Register named Header/Footer English and Polish parts in the child theme's `theme.json`. Store layout as native Group, Site Logo/Site Title, Navigation, Heading, Paragraph, Buttons and Social Links blocks as appropriate to the approved preset.

The seed creates the initial records once in the isolated demonstration. After that, WordPress's saved template-part/navigation records own edits. Frontend rendering must respect database overrides. Rebuilds or later theme updates must not silently rewrite the client's saved menu/footer choices.

Select the correct language part through a narrowly scoped frontend selector using the retained localization context and `get_block_template()`. Do not replace native template-part rendering with another file-reading callback.

### Navigation choice

Use native `core/navigation` plus `core/navigation-submenu` for straightforward dropdowns. Seed separate named English and Polish `wp_navigation` records, with page IDs and translated labels. Reference these records from the matching language header. Avoid an unrestricted automatic page-list fallback that could mix both languages or expose every utility page.

If the reviewed Harbour/Canopy design calls for richer grouped panels, reuse the existing `elcomware/mega-navigation` block and enable the navigation module. Its structured links remain editable inside a real saved template part. Preserve the preset's working fallback behavior where that is part of the selected pattern. Avoid creating a second custom dropdown system.

These alternatives share the same native template-part ownership. The final choice should follow the parent's preset review. There is no technical reason to install a separate page builder.

### Presentation and language

Reuse the selected preset's structural classes, necessary Base presentation assets and existing navigation CSS/JS, then apply Polish Abroad's approved colors, fonts, logo and spacing through the child theme. Do not keep the current wholesale parent-asset suppression while claiming the preset's full behavior is retained.

Retain only a small dynamic language-switcher component where current-page translation logic is necessary. The rest of the header stays editable blocks. Give Polish navigation labels explicit copy; any visible fallback gettext labels from the retained module also need verified Polish wording.

Use native Site Logo (with a Media Library attachment) instead of a fixed image URL, and native editable paragraphs/links for footer contact details and credit.

### Permissions and handoff

The normal Administrator account should manage Site Editor template parts, shared navigation, logo and global layout. The normal Editor account should manage Pages, News, Events, images and translation-linked content.

Core WordPress maps native template-part and navigation management to `edit_theme_options`. Standard Editor access to content therefore does not promise shared menu editing. Do not grant broad theme-editing capability solely to make a demo claim true. If the client later wants a volunteer to manage navigation, define that role deliberately and test its actual scope.

Official primary source: https://developer.wordpress.org/reference/functions/create_initial_post_types/

### Focused acceptance after implementation is approved

- Administrator changes a navigation label/order and footer text in the Site Editor; both changes persist and appear on separate frontend requests.
- Administrator changes the site logo using its native block.
- English and Polish headers select the correct saved parts/menus, and the language switch opens the exact counterpart.
- A linked page's slug changes and its page-ID menu link follows it.
- Editor retains content editing without gaining template/plugin/user administration.
- Browser review covers dropdown keyboard/touch behavior, focus, Escape and mobile presentation for the selected existing preset behavior.

These checks are proposed only. No new implementation or testing was performed for this read-only audit.

