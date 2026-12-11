# Polish Abroad — official main website images

Collected and verified on **11 December 2026** from the organisation's public website and public WordPress media records. Downloaded image bytes are preserved without re-encoding.

## Browse by content

| Folder | Unique files | Contents |
| --- | ---: | --- |
| [images](images/) | 12 | Visually reviewed event, community, building and scenery photographs. |
| [graphics](graphics/) | 73 | Supporting logos, posters, maps, screenshots, composites and illustrative images, including a decorative Easter image. |

Files are grouped by upload year and the associated published page. The `media-library` folders hold public attachments whose current published-page placement was not established. Their original attachment-page and API links are retained.

- [Photograph index](PHOTO-INDEX.md): previews, dimensions, context and source links for the 12 photographs.
- [SOURCES.json](SOURCES.json): complete provenance for all 88 successful source records, mapping to 85 unique image files, plus the 12 unavailable URLs.

Three source records share identical bytes with another media record. They point to the same stored file and remain separately documented, so source records and unique-file counts differ.

## What was checked

The collection covers 22 published pages, 57 published posts and both accessible pages of the public media endpoint. All **88 image records actually returned by the API** were downloaded successfully. The other 24 returned media records are documents and were outside this image collection.

The original endpoint reports 117 total media items but returns 112 distinct records across its two pages (95 + 17). A separate public image-only check reports 92 images but returns the same 88 accessible image records. This unexplained count discrepancy prevents a claim that the archive contains every file ever uploaded. No authenticated or unpublished media were requested.

Twelve old image URLs linked from guide pages returned HTTP 404. They concern historical 2012 guide illustrations such as work, health, education and benefits. They are retained under `unavailable_images` in the manifest, with source pages and exact attempted URLs. Follow-up checks confirmed the published `benefits.jpg` URL is still absent on both the www and canonical hosts, and `praca1.jpg` is absent on the canonical host.

## Source records and validation

Every stored file is mapped to its original public image URL, media record, attachment page, published source page and title where available, retrieval date, dimensions, file type, byte count and SHA-256. All 85 unique files passed image decoding, byte-count, dimensions and SHA-256 checks. Their total uncompressed-on-disk image size is **20,297,613 bytes**.

The public origin used was <http://polishabroad.co.uk/>. The HTTPS endpoint returned HTTP 503 during the initial collection. HTTP access required no login. The public sitemap endpoint returned HTTP 404; no administrative routes were accessed.

## Attribution and use

These files come from the organisation's public website. Their publication does not establish that Polish Abroad owns every image or grants a new reuse licence. Some photographs are general scenery or event-promotion images. Source context is preserved without identifying people or asserting that everyone pictured is a member of the organisation. Production use remains subject to the organisation's and photographers' rights and consent arrangements.
