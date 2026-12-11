# Polish Abroad — complete project checkpoint

Prepared by Elcomware on 11 December 2026. This is an independent proposal demonstration for **Stronger for Tomorrow**, with working native WordPress controls and editable communications samples. It is not a completed client commission or adopted identity.

## Start here

| Material | Location |
| --- | --- |
| Source-labelled photo collection | [Photo library](photo-library/), [photograph index](photo-library/PHOTOGRAPHS.md), [Facebook visual index](photo-library/facebook/INDEX.md), [CSV catalogue](photo-library/CATALOGUE.csv) |
| Live concept and role access | [Public review](https://polish-abroad-elcomware-concept.sumelong.chatgpt.site/review/) |
| Technical and financial quotation | [PDF](deliverables/Polish-Abroad-Technical-Financial-Proposal.pdf), [editable DOCX](deliverables/Polish-Abroad-Technical-Financial-Proposal.docx), [Markdown source](deliverables/Polish-Abroad-Proposal.md) |
| Website and sample lookbook | [15-page PDF](deliverables/Polish-Abroad-Concept-and-Samples.pdf) |
| Complete client attachment pack | [Lossless ZIP archive and restoration instructions](deliverables/RESTORE-SUBMISSION-PACK.md) |
| Editable samples | [Source files](samples/), [sample ZIP](deliverables/Polish-Abroad-Editable-Samples.zip) |
| Screenshots | [Ten current captures](screenshots/), [screenshot ZIP](deliverables/Polish-Abroad-Website-Screenshots.zip) |
| Reviewer instructions | [Demo access guide](notes/Polish-Abroad-Demo-Access.md) |
| Platform and preset decision | [Review](notes/Polish-Abroad-Platform-and-Preset-Review.md) |
| Financial assumptions | [Tax and payment notes](notes/Polish-Abroad-Tax-and-Payment-Notes.md) |
| Supplier records | [Internal decisions](notes/Polish-Abroad-Internal-Decisions.md), [unsent email drafts](notes/Polish-Abroad-Emails.txt), [package assembly guide](notes/Package-Guide.md), [supplier notes ZIP](deliverables/Polish-Abroad-Supplier-Notes.zip) |

The supplier working notes are preserved here because this is a complete project checkpoint. They are not additional client-facing deliverables, approvals or a new financial offer. The final attachment ZIP retains its original contents and excludes the internal working notes. Older path references such as `output/` inside the preserved notes refer to the preparation workspace; the table above is the repository location map.

The client ZIP is stored as a lossless `.zip.xz` file because its base64 upload exceeded the connector's per-request limit. `python scripts/restore-submission-pack.py` restores the original 13,335,834-byte ZIP and verifies its recorded SHA-256. This is an archive transport change; all original content is preserved.

The quotation remains a **£3,500 supplier offer** subject to its stated tax and scope assumptions. Eligibility of an overseas supplier, client VAT/reverse-charge position, translation responsibilities and production dates still require confirmation. The email files are drafts; this checkpoint does not send them.

## Website implementation

| Folder/file | Purpose |
| --- | --- |
| `dist/` | Published static review, 24 bilingual content routes plus review/demo support, original client assets and the launchable native WordPress bundle. |
| `wordpress/` | Focused child theme, content/events plugin, seeded bilingual content, native template parts, retained Elcomware packages and verified frontend snapshot. |
| `wordpress/build-demo.py` | Builds the native demo ZIPs and manifest from the reviewed source; retains vendor checksum checks. |
| `build_preview.py` | Compiles the static preview from the verified native WordPress HTML snapshot. |
| `verification/` | Exact-bundle checks, static-link report, browser/public-deployment observations and document QA receipts. |
| `research/` | Requirement matrix; CODESRIA/Canopy/Harbour/Alderbridge studies; Studio version/header/editability review; handoff notes. |
| `research/authoring/` | Preserved document/sample generators and focused native verification scripts; see its README before running. |
| `photo-library/` | Public-source image archive, grouped by website/platform/publisher; source manifests, image versions and coverage limits are retained. |
| `scripts/build-photo-catalogue.py` | Rebuilds the combined photo catalogue and verifies every saved image against its source manifest. |
| `PUBLICATION-MANIFEST.json` | File-level SHA-256 inventory of this assembled checkpoint, excluding the manifest itself. |

The source of the already-published Site was commit `b9fd69490261d9a5d698024a29e423683233ae90`. This checkpoint adds completed documentation, deliverables and the final publication receipt without changing the deployed frontend or native package bytes.

To inspect the saved static preview locally:

```sh
python -m http.server 4173 --directory dist
```

Open `http://127.0.0.1:4173/review/`. Starting the native WordPress demo requires access to the official WordPress Playground runtime. Each reviewer gets a disposable browser-local instance; it is not persistent shared production hosting. Published demo credentials are intentional and must never be used for production.

Before rebuilding or changing the website, read [README.md](README.md), [VERIFICATION.md](VERIFICATION.md) and the [authoring notes](research/authoring/README.md). The stored 24-route HTML export is a verified source snapshot; changes to native content/template parts require refreshing it and rerunning the relevant checks before regeneration.

## Scope of the saved checkpoint

All current finished proposal files, source samples, screenshot evidence and website code are present. Runtime caches, node dependencies, browser login/session snapshots, stale intermediate builds and large downloaded reference repositories are excluded. Their relevant source links and pinned hashes are recorded in the research studies. Original third-party tax/RFQ/reference downloads are not republished as new authored materials.

The source studies are dated research records. Earlier observations are preserved as such; the current installed runtime/version and final verification boundary are stated in the root README and verification report. A source note does not become a production acceptance certificate.

[Third-party notices](THIRD-PARTY-NOTICES.md) apply to retained package code, the organisation's mark and Facebook photographs. Publishing this repository does not grant an open-content licence to those assets.
