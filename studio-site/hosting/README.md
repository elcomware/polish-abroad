# Hosting files for the Polish Abroad site

These files sit at the web root on the live host, next to WordPress. They are not installed by Studio.

| File | Purpose | Before launch |
|---|---|---|
| `llms.txt` | Plain summary of the charity and its main pages for AI assistants and answer engines. | Replace `https://www.polishabroad.co.uk` if the live domain differs. Keep it in step with the menu. |

Search and AI checklist (done in the site content, no extra plugin):

- Each page and post has its own search description in both languages (Site Features Localization SEO field).
- `hreflang` links for English and Polish, and canonical URLs, come from Site Features Localization.
- The WordPress sitemap is at `/wp-sitemap.xml`; `robots.txt` points to it.

Still open as Studio items (reported to Elcomware, not patched here): hiding the users sitemap and author pages, social sharing cards (Open Graph), organisation structured data, and a cookie-free analytics slot.

After launch: verify the site in Google Search Console and Bing Webmaster Tools and submit the sitemap. Bing also feeds several AI assistants.
