# Polish Abroad — platform and preset decision

Prepared for Frankline Sumelong, 11 December 2026. This is the supplier's technical decision note, not a claim of a previous commissioned client project.

## Recommended foundation

Use **Elcomware Base and Elcomware Site Features with a focused Polish Abroad child theme and small content plugin**. Draw the appropriate page compositions from Harbour, Canopy and Alderbridge. Keep the final site centred on the charity and its Saturday School, with ten English pages and their ten Polish equivalents, news, events and the agreed forms.

The existing demo began with the verified **0.5.0 Base and Site Features packages**. It did not install one complete named preset. The refinement uses the existing retained navigation component and native WordPress editing model, alongside client-specific page content and presentation. This is honest component reuse; it should not be described as an unchanged Canopy, Harbour or Alderbridge installation.

The Studio agency installer is a setup tool. The retained theme and Features plugin provide the client runtime after handover. A more extensive CODESRIA institutional stack would bring research/publication structures and workflows beyond this small charity brief. Its neutral document-generation methods can be reused for communication templates; its institution-specific identity and photographs must not be transferred.

## Version verification

| Source inspected | Version shown in Base, Features and Studio | Meaning |
| --- | --- | --- |
| Main, `9c268a9c4f448c6b89cc03110a240ba5cfc83870` | 0.5.0 | Verified merged baseline used by this demonstration |
| `validation/studio-setup-workspace-20261210`, `2f5909ce898600f77d9d333d2e83f7b5209d31ea` | 0.5.1-rc.13 | Newer unmerged review candidate; useful source for recent pattern improvements |
| Latest branch recheck, `e4348aff6baf9fe78b7ea3a41b2a11f310b49b67` | 0.5.1-rc.15 | Development branch advanced during this work; all three component headers rechecked, runtime not substituted |
| 0.5.2 | Not found in the inspected branch tips, tags, releases, commit or PR searches | Do not relabel an earlier package as 0.5.2 |

The source study is pinned to rc.13; a later live recheck on 11 December found rc.15 in all three headers. These are the repository's observed versions at those checks, not a promise that its branches will remain unchanged. [Main source](https://github.com/elcomware/wordpress-studio/tree/9c268a9c4f448c6b89cc03110a240ba5cfc83870) · [Candidate source](https://github.com/elcomware/wordpress-studio/tree/2f5909ce898600f77d9d333d2e83f7b5209d31ea).

## What was studied and selected

The three original reference archives were downloaded from the supplied GitHub directory, verified against its SHA-256 manifest, and inspected as actual HTML/CSS/JavaScript plus their supplied desktop/mobile images. Their native WordPress implementations were also read. Static appearance and native CMS behaviour were assessed separately.

| Reference | Useful design and implementation lessons | Polish Abroad application |
| --- | --- | --- |
| **Harbour** | Welcoming split introduction; clear visitor routes; rich menu panels with overview, named groups, small icons and useful descriptions; native shared-part ownership | Charity homepage, community routes and the retained Mega Navigation block |
| **Canopy** | Compact sticky masthead; readable editorial hierarchy; native content blocks; focus-restoring top link; newer in-flow shortcuts | Shared frame, restrained spacing, useful links and independent Back to top |
| **Alderbridge** | New/current-family front desk; clear learning information; progressively enhanced keyboard tabs; editable school footer | Saturday School introduction and family information desk, using existing school/news/event/contact destinations |

The original HTML menus are richer than the plain core submenus used by the native Canopy and Alderbridge ports. The **existing `elcomware/mega-navigation` block** already provides editable descriptions, groups, icons and optional featured links. It is therefore the appropriate existing component for the chosen richer panels. [Navigation source](https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/modules/navigation/navigation.php).

The source's mobile boundaries differ between presets. The retained navigation's CSS and JavaScript must be used as one matching component, with a deliberate layout for longer Polish labels. Copying a breakpoint from a different preset without updating its behaviour would create avoidable menu defects.

## Native ownership and maintenance

The initial demonstration's page bodies were editable WordPress content, but its whole header/footer strings were read from packaged JSON. That did not prove shared-menu ownership. The refinement replaces that boundary with real `core/template-part` headers and footers. Saved WordPress overrides must control the frontend; logo, menu labels/groups and footer copy must be editable through the appropriate Administrator controls.

The ordinary Editor role remains for pages, news, events and media. It should not gain theme-management privileges merely to make a navigation screenshot more impressive. The only dynamic language control should use actual English/Polish counterpart links and explicitly handle a missing translation.

The school desk reuses the retained Alderbridge tab behaviour. Without JavaScript, both audience groups remain readable links. It does not introduce a parent portal, pupil account system, school-fee payment or automated enrolment workflow. Those services are outside the agreed brief.

## Photography and visual direction

Use the real community and school photographs obtained from Polish Abroad's public Facebook page. Preserve their natural proportions, retain source credits and avoid placing text over faces. These are web preview images; the organisation should supply approved original-resolution files for launch and confirm publication rights/consent.

A wide video hero or automatic carousel is unnecessary for this content set. The reference layouts supply structure, hierarchy and useful behaviour; their fictional imagery, donor flows, institutional claims and decorative treatments are not client content. [Polish Abroad Facebook source](https://www.facebook.com/polishabroadNI/).

## Financial consequence

Keep the base supplier quotation at **£3,500 for the defined scope**. Reusing existing components supports that budget, but adding an entire institutional feature set or unbounded brand kit would undermine it. Include the defined communication starter set, and price the extended template family separately at **£950**, subject to agreement. Hosting/domain and local photography are separate RFQ allowances.

Use the dedicated tax note for the conditional Togo/UK treatment. Payment arriving from the UK does not by itself establish a flat VAT percentage on the bank transfer, and the potential buyer reverse charge must be clarified before calling the price a guaranteed all-in customer cost.

## Review boundaries

The source studies establish what was read and what should be reused. The final native bundle passed 86 focused checks, including real saved header/footer/logo changes and Editor write restrictions. Managed-browser review confirmed native editing controls, desktop/mobile layouts, language links, menu Escape/focus, school keyboard tabs and Back to top. The access guide and release receipts state the remaining production boundaries. The demonstration remains a purpose-built proposal reference, not a claim of an awarded Polish Abroad or CODESRIA engagement.

[Reference directory](https://github.com/elcomware/wordpress-studio/tree/validation/studio-setup-workspace-20261210/references) · [Verified archive manifest](https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/references/manifest.json).
