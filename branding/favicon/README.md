# Polish Abroad favicon / site icon

Cut from the official transparent logo
(`photo-library/official-website/graphics/2015/media-library/polishabroad-logo-large--wp5.png`).
Nothing redrawn: the artwork is the real logo, scaled.

| File | Use |
| --- | --- |
| `polish-abroad-badge-512.png` | Master: the logo (globe + "Polish Abroad") in a white circle, transparent outside. WordPress Site Icon. |
| `polish-abroad-badge-192.png` | Android / web app icon |
| `polish-abroad-badge-180.png` | Apple touch icon |
| `polish-abroad-badge-32.png` | Browser tab (the name is too small to read at this size) |
| `polish-abroad-globe-*.png` | Globe only, transparent. Clearer choice for the 32 px browser tab. |

The web address line under the wordmark is left out because it is unreadable at icon sizes.
Rebuild: `python3 branding/favicon/make-favicons.py <logo.png> branding/favicon`
