# Hosting files for the Polish Abroad site

These files sit at the web root on the live host, next to WordPress. They are not installed by Studio.

| File | Purpose | Before launch |
|---|---|---|
| `security-headers.htaccess` | Security headers, XML-RPC block, no directory listings, no access to config/backup files (Apache). | Paste above `# BEGIN WordPress` in `.htaccess`; turn on HSTS only after HTTPS works everywhere. |
| `llms.txt` | Plain summary of the charity and its main pages for AI assistants and answer engines. | Replace `https://www.polishabroad.co.uk` if the live domain differs. Keep it in step with the menu. |

Search and AI checklist (done in the site content, no extra plugin):

- Each page and post has its own search description in both languages (Site Features Localization SEO field).
- `hreflang` links for English and Polish, and canonical URLs, come from Site Features Localization.
- The WordPress sitemap is at `/wp-sitemap.xml`; `robots.txt` points to it.

From Site Features rc.25 (page redesigned in rc.28), **Settings → Website launch** handles author privacy (users sitemap, author pages and the public users API are blocked), sharing cards (Open Graph and X), and the organisation record (JSON-LD on the home page). `02-content.php` fills in Polish Abroad's name, address, charity number, logo, Facebook page and default sharing image. Analytics stays **off** until Polish Abroad chooses a cookie-free provider; update the privacy page when it is switched on.

After launch: verify the site in Google Search Console and Bing Webmaster Tools and submit the sitemap. Bing also feeds several AI assistants.

Launch checklist (RFQ section D):

- HTTPS on the live domain before launch. The enquiry forms only switch on over HTTPS (a deliberate safety rule in Site Features).
- WordPress, theme and plugins on current versions; automatic minor updates on.
- Daily backups kept off the server (host backups or a backup plugin), at least 30 days kept, and one test restore before handover.
- Polish Abroad owns the domain and hosting accounts and holds the Administrator login; volunteers get Editor accounts; supplier access removed or reduced at handover.
- Never upload this repository to the web root: it holds internal notes. Only WordPress, the two Studio packages and these hosting files go on the server.
