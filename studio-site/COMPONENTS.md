# Polish Abroad page foundation

Every page is built from the same small set of parts, so pages stay consistent as content is added.
In the block editor they are under **Patterns → Polish Abroad**. All of them are on the private page
**Components (design reference)** (`/en/components/`, visible to logged-in admins only).

## Page rhythm

| Part | Rule |
|---|---|
| Page hero | Full-width photo with text over it. Height 300–420 px (280 px on phones). One kicker, one title, one short line. |
| Section | One idea per section. Kicker, heading (max ~22 characters per line), then content. Vertical padding 48–84 px. |
| Surfaces | Paper (default), Sand (`pa-sand` on the section) to separate neighbours, Navy for the closing call to action. |
| Corners | Square: 2 px on buttons, 4 px on cards and panels. No shadows on cards. |

## Components (CSS class → when to use it)

| Component | Class | Use for |
|---|---|---|
| Columns | `pa-grid pa-grid--2/3/4` | Any side-by-side content. Drops to 2 then 1 column on smaller screens. |
| Card with icon | `pa-card pa-card--icon pa-ico pa-ico--{school, support, community, project, events, volunteer, heart, language, shield}` | Services, routes, ways to help. |
| Card with photo | `pa-card pa-card--media` | Projects, programmes, people. |
| Key facts | `pa-markers` | 3–4 short facts in a row (year, days, languages, charity number). |
| Steps | `pa-steps` (numbered list) | How to enrol, how to volunteer. |
| Checklist | `pa-checklist` | What to bring, what is included. |
| Notice | `pa-notice pa-notice--info / --success / --alert` | One-line status: dates to confirm, closures, enrolment open. |
| Quote | `pa-quote` | A parent, pupil or volunteer voice. |
| Tags | `pa-tags` | Age group, language, venue. |
| Photo and text | `pa-media-text` (`--flip` for photo on the right) | A short story beside one photograph. |
| News and events list | `pa-feed` (automatic) | Every list of posts: News, Upcoming events, Past events, home page. Same card everywhere. |
| Text link | `pa-more` | "Read more →" at the end of a card or section. |

The helpers that build these are in `components.php`; page bodies in `content.php` use them.

## Announcements and cookies

- **Announcement bar** (top of every page): edit it in Appearance → Editor → Patterns → Header (EN and PL). Delete the block to turn it off. Visitors can close it; it comes back when the text changes. `PA_ANNOUNCE` in `content.php` switches it off for new builds.
- **Pop-up**: the "pa-popup" group in the Footer part. Shown once per visitor (after their cookie choice, never on pages with a form). Delete it or set `PA_POPUP` to `false` to turn it off.
- **Cookie choices**: bottom panel with Accept all / Reject optional / Choose (switches for Statistics and Videos and maps). The footer link "Cookie settings" reopens it. The site sets no cookies for visitors today; anything optional added later (analytics, YouTube or map embeds) must wait for `window.paConsent()` to allow it, or listen for the `pa:consent` event. Choices are kept in the visitor's browser (localStorage), not a cookie.
- Behaviour lives in `site.js`, which `02-content.php` writes into the footer.

## Home page

The home page (`home.php`) is built from core WordPress blocks, so every part can be edited in the block editor.
Each section below the hero is also saved as a pattern (**Patterns → Polish Abroad**, titles starting "Home:").
Styles are in `site.css` under "Home page (pah-*)".

| Section | Blocks | Notes |
|---|---|---|
| Hero and route strip | Group, Image, Video, Buttons | Unchanged: film plus cinematic photo carousel, see README. |
| Welcome | Columns, Heading, Paragraph | Short label beside one large statement, then four facts on a hairline. |
| What we do | Columns per row, Image | Editorial index: photograph, tag, title, one line, "Learn more". |
| Saturday School | Media & Text (full width, image fill) | Photograph left, navy copy right with When/Where/Who rows and two buttons. |
| News and events | Columns, Query Loop ×3 | Latest story large, three more as a list, and a diary of events (upcoming and past). |
| Gallery | Gallery | Five photographs in a mosaic; the first is large. Swap photos in the editor. |
| Questions | Columns, Details | Click-to-open answers. Add or remove Details blocks freely. |
| Take part | Columns, Paragraph | Volunteer, partner, support, then the Stronger for Tomorrow funders. |

## Header behaviour

The announcement bar and the top strip scroll away; only the main row (logo, menu, Send an enquiry) stays pinned.
Once pinned, that row turns gradually see-through with a frosted blur (`site.js`, `--pa-mast-alpha`). Visitors whose device
asks for reduced transparency get a solid row.
