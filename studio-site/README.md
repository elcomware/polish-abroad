# Polish Abroad on Elcomware Studio

This folder rebuilds the Polish Abroad site on Elcomware Studio's **Harbour** preset, without a custom theme or plugin. It replaces the earlier `wordpress/` child theme and content plugin.

The scripts only write ordinary WordPress content: pages, posts, media, header and footer template parts, one template override, and the site's Additional CSS (`site.css`). Volunteers edit all of it in the normal WordPress editor. The Elcomware Base theme and Site Features plugin stay on the site after Studio is removed.

## Build a local copy

On Windows with Laragon, follow [LARAGON.md](LARAGON.md).


1. Install WordPress 6.6 or later, set pretty permalinks, then install the Elcomware Studio ZIP 0.5.1-rc.28 or later (Media folders, bilingual Harbour header/footer, Harbour language dropdown, and the redesigned Settings → Website launch). Tested with rc.28.
2. `wp eval-file studio-site/00-apply-harbour.php` applies Harbour with every page published and set as the front page.
3. `wp eval-file studio-site/01-languages.php` turns on English (default) and Polish through Site Features Localization, plus the Media folders module.
4. `wp eval-file studio-site/02-content.php` loads the bilingual content, real photos, logo, and the EN/PL header and footer. You can run it again safely: it updates the records it created.

## Home hero: film and cinematic slideshow

- **Slideshow** (default when there is no film): six scene photographs (performance, story time, folk costume, chess, workshop, community) with slow zoom and pan, crossfades and a short scene caption. The Pause button also stops the zoom; it stays still when the visitor's device asks for reduced motion. Change the style with `PA_HERO_STYLE` in `content.php` (`kenburns`, `fade` or `still`), or later with the hero block's Additional CSS class `pa-cine--kenburns`, `pa-cine--fade` or `pa-cine--still`.
- **Film**: put `hero-loop.mp4` (wide), `hero-loop-mobile.mp4` (portrait, used on phones) and `hero-poster.jpg` in `media/hero/` and run `02-content.php` again. The hero then plays the film, silent and looping, with a Pause button. `PA_HERO_MODE` (`auto`, `video`, `images`) forces one or the other; admins can also switch in the hero block's settings.
- The film in `media/hero/` is a client demo (Polish Saturday School archive photographs, made by Codex). It shows identifiable pupils: confirm Polish Abroad's photo consent before it goes on a live site, and remove it from this repository after the review.

## Page foundation

Pages, patterns, the announcement bar, the pop-up and the cookie panel are described in [COMPONENTS.md](COMPONENTS.md).

## What is still needed from Polish Abroad

- YouTube and LinkedIn links in the top bar are placeholders (polishabroad.co.uk has none yet). Replace them with real channels or remove them.

- Photo consent. The site now uses five photographs from `photo-library/` (the two Polish Abroad websites), resized to 2,000 px or less with EXIF removed, plus two Facebook images on the card competition story. Many show children, so Polish Abroad should confirm it is happy for each one to be used before launch.
- Class times, venue, term dates and fees for the Saturday School.
- Policy documents, team profiles, and the privacy policy details.
- A native-speaker review of the Polish copy.
- Who checks the enquiry inbox. The enquiry and volunteer forms (EN and PL) are live: Site Features stores each message in **Settings → Service requests**, a private inbox for administrators, with a spam trap, rate limit and 30-day automatic deletion. On a local copy the native form only appears when WordPress runs with `WP_ENVIRONMENT_TYPE` set to `local` and the site address is `http://127.0.0.1:…` (not `localhost`); otherwise the page shows an "Email us" card. They do not email anyone yet, so a named person must check that inbox (an email alert is requested from Studio). The forms only appear over HTTPS; on an `http://` Laragon copy the page shows the email fallback instead.
- A newsletter provider (for example MailerLite or Brevo, both free for a small list). Put its form URL in `PA_NEWSLETTER_ACTION` in `content.php`. Until then the footer sign-up opens the visitor's email app with a ready-made request to info@polishabroad.co.uk and says so on screen.
- Approval of the privacy page draft (controller, lawful basis, 30-day form retention, no visitor cookies, rights and ICO).
