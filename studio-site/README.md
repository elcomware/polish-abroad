# Polish Abroad on Elcomware Studio

This folder rebuilds the Polish Abroad site on Elcomware Studio's **Harbour** preset, without a custom theme or plugin. It replaces the earlier `wordpress/` child theme and content plugin.

The scripts only write ordinary WordPress content: pages, posts, media, header and footer template parts, one template override, and the site's Additional CSS (`site.css`). Volunteers edit all of it in the normal WordPress editor. The Elcomware Base theme and Site Features plugin stay on the site after Studio is removed.

## Build a local copy

1. Install WordPress 6.6 or later, set pretty permalinks, then install the Elcomware Studio ZIP (0.5.1-rc.20 or later (tested with rc.21), which adds Media folders). Two small Studio fixes on `feat/harbour-localized-parts` are needed for a bilingual Harbour site: Polish header/footer switching with the logo, and Polish form wording.
2. Apply Harbour with every page published and set as the front page (Studio → Review → Apply, or `ecs_apply()`).
3. `wp eval-file studio-site/01-languages.php` turns on English (default) and Polish through Site Features Localization, plus the Media folders module.
4. `wp eval-file studio-site/02-content.php` loads the bilingual content, real photos, logo, and the EN/PL header and footer. You can run it again safely: it updates the records it created.

## What is still needed from Polish Abroad

- Photo consent. The site now uses five photographs from `photo-library/` (the two Polish Abroad websites), resized to 2,000 px or less with EXIF removed, plus two Facebook images on the card competition story. Many show children, so Polish Abroad should confirm it is happy for each one to be used before launch.
- Class times, venue, term dates and fees for the Saturday School.
- Policy documents, team profiles, and the privacy policy details.
- A native-speaker review of the Polish copy.
- The form destination mailbox. Forms are still placeholders.
