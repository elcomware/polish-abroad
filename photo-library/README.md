# Polish Abroad photo library

Collected and checked on **11 December 2026**. Images are organised in source-labelled subfolders, with a source link and file record for every saved image.

The archive contains **392 image files**: photographs, supporting graphics, and clearly labelled Facebook display versions. Together the images occupy **159,384,752 bytes (152.00 MiB)**. There are **377 distinct SHA-256 hashes**; 15 identical files occur in both official-site folders because both sites published them. The combined catalogue records these cross-source duplicates.

## Start here

- **[Photograph index](PHOTOGRAPHS.md)** — 163 photograph files from the main website, Saturday School website and attributed partner publications. Three are identical photographs published by both official sites, so this index represents 160 distinct file contents.
- **[Facebook visual index](facebook/INDEX.md)** — the 96 accessible gallery previews and two larger post-display versions, with links back to each source photo.
- **[Complete catalogue — CSV](CATALOGUE.csv)** — open in Excel, LibreOffice or another spreadsheet to filter by source, image type, dimensions and filename.
- **[Complete catalogue — JSON](CATALOGUE.json)** — the same file-level inventory, source links, checksums, coverage limits and cross-source duplicate groups.

## Source folders

| Folder | Saved image files | Contents and coverage |
| --- | ---: | --- |
| [official-website](official-website/) | **85** | **12 photographs** in `images/`; **73 graphics** in `graphics/`. Collected from [polishabroad.co.uk](http://polishabroad.co.uk/). Grouped by upload year and source page. |
| [saturday-school](saturday-school/) | **196** | **138 photographs** in `images/`; **58 graphics** in `graphics/`. Collected from [the Saturday School website](http://passderry.polishabroad.co.uk/). Grouped by upload year and source page/event. |
| [partner-sources](partner-sources/) | **13** | Photographs from Derry City and Strabane District Council, Derry Now, Ireland Live and Polski Magazyn NI. Subfolders identify the publisher and, where applicable, the magazine issue/event. |
| [facebook](facebook/) | **98** | **96 gallery previews** plus **2 larger post-display images**, representing **96 Facebook photo IDs**. Includes 67 photograph files, 2 photographs of artwork and 29 graphics. The versions are kept in separate subfolders. |
| [instagram](instagram/) | **0** | Search record and account-verification status. No official organisation account was verified. |
| [linkedin](linkedin/) | **0** | Search record and account-verification status. No official organisation page was verified. |
| **Total** | **392** | Files remain associated with the source that published them. |

Every populated source folder has a `SOURCES.json` manifest and a readable README. The school folder also includes its own CSV. Source records retain available page titles, publication/upload dates, original public media URLs, dimensions, byte counts and SHA-256 checksums. Dates copied from a website are publication/upload metadata, not verified camera capture dates. Photographer credits are retained where the source provides them.

## Image versions

### Official websites

The main-site and school files preserve the exact downloaded public image bytes. They have not been enlarged, cropped, retouched or re-encoded for this archive. These are the source versions published by the websites; they are not necessarily the photographer's camera originals.

### Facebook

`facebook/public-gallery-previews/` contains the exact small images displayed in the anonymous public photo grid. They are approximately **206 pixels wide** and may be square crops made by Facebook. Their role is to identify and trace the source photographs; they are not full-resolution artwork.

`facebook/post-display-images/` contains two larger versions previously retrieved from the public Christmas-card achievement post: **514 × 590** and **448 × 590** pixels. The same two photo IDs also appear in the gallery previews. No separate full-size Facebook export was recovered. The exact photo permalinks are preserved; temporary CDN download URLs were not retained for these browser downloads.

### Partner publications

The partner manifest distinguishes unchanged publisher display images, exact JPEG streams embedded in PDFs, and PDF-derived extractions with colour interpretation. The council image and two issue-25 magazine photographs use the latter method. Source PDFs, unrelated advertisements and unusable colour variants are excluded from the image folders.

## Collection coverage and remaining gaps

| Source | Verified coverage | Limit |
| --- | --- | --- |
| Main website | 22 published pages, 57 posts; all **88 returned image records** saved as 85 unique files. | Image-only API reports 92 images but returns 88. General media API reports 117 records but returns 112, including 24 documents. Twelve old guide-page image URLs were unavailable. |
| Saturday School | 10 published pages, 39 posts; all **284 returned image records** saved as 196 unique files. | API reports 285 images but returns 284. Exact duplicates share one file within this folder. |
| Facebook | All **96 gallery entries exposed in the anonymous session** were saved, plus the two existing larger post-display versions. | A non-dismissible sign-in prompt prevented further gallery access. Older entries and a complete full-resolution account export were not collected. |
| Partner publications | 13 photographs whose source pages associate the event or organisation entry with Polish Abroad. | This is a verified selection from accessible publications, not every photograph ever published by third parties. Joint-event photographs do not establish that everyone pictured belongs to Polish Abroad. |
| Instagram / LinkedIn | Two search engines and official-site links checked for matching organisation accounts. | No official account verified. This does not establish that an account does not exist. Personal profiles and unrelated organisations were excluded. |

This archive therefore records the accessible collection precisely; it does **not** claim to contain every historical photograph on the internet or the complete social-media accounts.

## Verification and provenance

All 392 files decode as images and match their recorded dimensions, sizes and SHA-256 checksums. Every physical image file has a source record; there are no unindexed or missing archive images. See the [verification receipt](../verification/photo-library-receipt.json).

To rebuild the combined indexes and repeat those checks locally, run the following command from the repository root with Python and Pillow installed:

```sh
python scripts/build-photo-catalogue.py
```

The command reads the preserved source manifests and files. It does not download or modify images.

Copyright and any applicable publication or consent arrangements remain with the respective rights holders. Source attribution does not create a new reuse licence. See the repository's [third-party notices](../THIRD-PARTY-NOTICES.md).
