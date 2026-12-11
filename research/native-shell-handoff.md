# Polish Abroad native shell handoff

## Verified candidate

The shared native WordPress shell is implemented and the exact candidate passed **86 of 86 focused HTTP/cookie/REST checks** on 11 December 2026. All 24 content records were then rendered anonymously after every temporary test change was restored.

- Site: `/workspace/sites/polish-abroad-concept`
- Bundle: `dist/demo/wordpress-playground.zip`
- Bundle size: **1,313,270 bytes**
- Bundle SHA-256: `a3916c8fe05dfd7b5048c38ed1b878a118634b2d0e3ad756bedcce155c7279c8`
- Receipt: `/workspace/scratch/5eee400842cb/research/native-shell-wordpress-receipt.json`
- Export: `/workspace/scratch/5eee400842cb/research/native-rendered-pages.json`
- Export size: **1,234,245 bytes**
- Export SHA-256: `14f9e4dbda00eadf579db8bcd0752831c20fedfdb5f0575193a23f960084fff6`

No source mutations were made during the successful run. The verification fixture appends only a metadata-export PHP step to a temporary copy of the blueprint; all installed package resource bytes match the published candidate bundle.

## Source ownership

| Purpose | Source in Site checkout |
|---|---|
| Shared native runtime and export metadata | `wordpress/polish-abroad-demo/inc/shared-shell.php` |
| Seed saved template parts, page-ID menu links, logo and approved Media Library images | `wordpress/polish-abroad-demo/inc/seed-shell.php` |
| Six editable native template parts | `wordpress/polish-abroad-demo/parts/{review-band,header,footer}-{en,pl}.html` |
| Six native mounting templates | `wordpress/polish-abroad-demo/templates/*.html` |
| Theme registration, frontend/editor assets and demo behavior | `wordpress/polish-abroad-demo/functions.php`, `theme.json`, `style.css` |
| Native content blocks and editor registration | `wordpress/polish-abroad-content/` |
| Explicit demo initialization and content seed | `wordpress/setup-demo.php`, `wordpress/seed-demo.php` |
| Single initial bilingual menu model | `dist/assets/site-navigation.json` |
| Scoped shared shell presentation | `dist/assets/preset-shell.css` |
| Canonical Home/School content and styling, owned by root | `dist/assets/site-content.json`, `home-refinement.css`, `content-refinement.css` |
| Repeatable bundle build | `wordpress/build-demo.py` |

The menu model initializes saved WordPress template parts. It is not a frontend JSON renderer. The old JSON `templates` map and four raw header/footer HTML assets were removed. Normal native `wp_template_part` database saves control the displayed shell.

## Retained source

Both installed Elcomware packages remain **0.5.0** from main commit `9c268a9c4f448c6b89cc03110a240ba5cfc83870`:

- Base SHA-256: `1690fa52a110cfb84d96c03fe555c926dca155385646cce247f35df3acdd8479`
- Site Features SHA-256: `4c3aac8469dc4d530b7e5b4a7be4ed3d8d2e7e88a9c4271a5a1e422826fdf368`

Enabled feature modules are localization, icons and navigation. The Studio installer is excluded. Retained navigation CSS/JS, Base back-to-top JS and Alderbridge school desk JS are copied byte-for-byte from those verified packages. Their exact hashes and source members are in `dist/demo/build-manifest.json`. GPL source notices remain with the packages and the static runtime license copy.

The unmerged candidate reference design informed composition only; no release-candidate runtime was installed. A vendor navigation asset query still says `ver=0.4.4`, as in its unchanged source, and is not the package version.

## What the successful native run establishes

- English and Polish Home/School pages return 200 with the expected document language and exactly one counterpart switch.
- Each page has one retained navigation tree and a real core Site Logo.
- Both named demonstration accounts authenticate through native WordPress password login.
- Administrator settings access works. Editor content/event access works, while settings, plugin management and new-user management remain denied.
- Editor cannot write the shared header template part: native REST returns 403. Template reads are intentionally permitted by WordPress to content editors and are not treated as administrative write authority.
- Six native EN/PL review-band/header/footer parts exist. The menu has four editable primary items.
- Editing the English menu label through native template-part storage changes the anonymous English header without replacing the Polish header. Restoration succeeds.
- Editing footer copy changes the anonymous footer. Restoration succeeds.
- Selecting another seeded image through the native `site_logo` setting changes the header logo. Restoration to the organisation logo succeeds.
- Page-ID menu links follow an edited school permalink, including its `#parents` fragment, without retaining the old URL.
- A drafted school page is omitted from navigation targets; publication restoration restores the links.
- Both languages' three Home card icons are stored inside explicit native Custom HTML child blocks.
- All five temporary state changes are restored with HTTP200 before the clean anonymous export. Export documents contain no administrator toolbar and the export client has no logged-in WordPress cookie.

The focused run does not claim browser layout, complete accessibility conformance, production hosting, mail delivery or a production release gate.

## Exact static export contract

`native-rendered-pages.json` contains:

- `pages[]`: `key`, `lang`, `id`, `source_path`, `native_url`, `html`.
- `native_root`, `native_asset_base`, `static_asset_base`.
- `url_map` and `asset_map`; aliases `assets` and `maps.{urls,assets}`.
- `review_url` and `static_review_url`.
- `captured_stylesheets[]`, `skipped_stylesheets[]`.
- Source bundle SHA, metadata fixture SHA, and anonymous export boundary.

Six unique linked frontend stylesheets were already covered by the explicit asset map or child asset prefix. There were no additional unmatched CSS files to cache, so both stylesheet arrays are empty. The cache directory is `/workspace/scratch/5eee400842cb/research/native-static-assets/`.

Home has 15 native inline style blocks; preserve native inline styles and stylesheet order when compiling the static pages. Linked CSS order is retained navigation, site, child theme, shell, School refinement, Home refinement. The static compiler should map real rendered URLs/assets rather than independently reconstructing a second navigation tree. Known actual vendor scripts, demo form script and the small static site script are attached by root after native JS tags are removed.

## Commands

Build from the Site checkout:

```bash
python3 wordpress/build-demo.py
```

Focused verification and clean export:

```bash
python3 /workspace/scratch/5eee400842cb/research/verify-native-shell.py
```

The harness launches official Playground CLI with PHP8.3, WordPress7.2 requested, port9451 and six workers. The server, native cookie sessions and HTTP requests run in the same Python command because separate executor calls do not share loopback namespaces. No standalone browser infrastructure is used.

## Independent source review and remaining browser checks

Independent report: `/workspace/scratch/5eee400842cb/research/independent-ui-source-review.md`.

It identified two concrete issues, both corrected before this candidate: white-on-white shortcut links/focus styling, and an icon seed expression that had stopped matching after `aria-hidden` was added. The final bundle includes the narrowly scoped contrast correction and attribute-tolerant icon wrapper.

Root retains the browser checks for responsive navigation around 700/701px; sticky headers and native toolbar offsets at 782/600px; an actual native Home editor opening; School tab interaction; back-to-top focus; and final static/native visual parity. The native runtime and static preview are separate review surfaces: edits inside an isolated browser WordPress session do not rewrite the public static proposal pages.

## Approved image integrity

Both Facebook photographs remain unaltered in static assets, the native theme and seeded Media Library originals:

- `community-achievement.jpg`: 46,467 bytes; SHA-256 `ea0f85cb32282d9e0c479b1462dd0fd38fc8c1ee9657c2b34c879e9fa4d977c5`.
- `school-creative-work.jpg`: 38,621 bytes; SHA-256 `1cb67f7a76b8ce25702bf6a1aa40ead7fee64bd7805abf17fdf73dc2303591d9`.

The stable source credit/provenance is in `dist/assets/photo-provenance.json`. Public proposal review does not substitute for the organisation approving production originals and consent.
