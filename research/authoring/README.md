# Preserved authoring and verification scripts

These are the actual scripts used during preparation, retained as source and method records. Their original workspace paths and tool-specific dependencies remain visible. They are not presented as a portable, one-command document build. The finished deliverables and editable files are complete in the repository without executing these scripts.

## Current website builds

Use the repository-root `wordpress/build-demo.py` and `build_preview.py` as the current website builders. The copy of `compile-native-preview.py` under `historical/` is a previous compiler checkpoint and is not authoritative. The other historical scripts performed one-time transformations of native template parts and content. Do not replay them blindly over the finished project.

Native ZIP creation can change ZIP timestamps and therefore bundle hashes. If rebuilding, regenerate the native verification receipt and anonymous WordPress export against that exact new bundle before publishing. Keep the existing verified bundle when only reading or reviewing the checkpoint.

## Document and sample authoring

| Script | Role and requirements |
| --- | --- |
| `build-polish-proposal.py` | DOCX proposal from Markdown, using Python `python-docx`; its original ROOT/output paths need remapping. |
| `verify-polish-proposal.py` | Proposal text/layout checks; expects the preparation workspace and document-render outputs. |
| `build-polish-samples.py` | Word and HTML sample generation; inspect its path constants before running. |
| `build-samples.mjs` | Editable PowerPoint files using `@oai/artifact-tool` plus the preparation environment's presentation helper and renderer. These environment-owned dependencies are not vendored. |
| `build_lookbook.py` | PDF visual review using Python ReportLab, Pillow, installed DejaVu fonts, screenshots and sample-render images. |
| `verify-native-shell.py` | Focused native WordPress shared-header/footer, role, navigation and export checks in a disposable official Playground CLI instance. |
| `verify-final-wordpress.py`, `verify-photo-wordpress.py` | Earlier functional/photo-specific checks preserved with their original scope. They do not supersede the final native-shell receipt. |

The document authoring workspace originally used `/workspace/scratch/5eee400842cb`, the Site checkout `/workspace/sites/polish-abroad-concept`, and screenshots under `/workspace/shared/polish-abroad-screenshots`. Adapt paths in an isolated scratch workspace when regenerating; do not mistake these historical absolute paths for a required production layout.

| Original authoring input | Saved location in this repository |
| --- | --- |
| `output/Polish-Abroad-Proposal.md` | `deliverables/Polish-Abroad-Proposal.md` |
| `output/samples/` | `samples/` |
| `research/polish-abroad-current-logo.png` | `samples/assets/Polish-Abroad-Existing-Logo.png` (same source logo bytes) |
| `generated_images/exec-e48f61f0-2662-42de-a29a-9f0b13fa4c53.png` | `samples/Logo-Refinement-Concept.png` (retained optional concept) |
| `research/sample-renders/` | `research/authoring/sample-renders/` |
| `/workspace/shared/polish-abroad-screenshots/` | `screenshots/`; the email-signature review image, if used, is in `research/authoring/review-assets/` |
| `research/playground-test-runtime/node_modules/.bin/wp-playground-cli` | Not vendored. The recorded test runtime was official Playground CLI 3.1.68. Install a compatible isolated runtime and configure the script path before rerunning. |
| `research/home-refined-*.html`, `research/school-refined-*.html` | `research/authoring/historical/content-snapshots/` |

The 20 saved sample-render PNGs preserve the reviewed authoring inputs used by the lookbook. Other redundant render caches and obsolete candidate Office files are excluded. Document QA JSON under `verification/documents/` is historical evidence, not a rerun performed by this packaging checkpoint. The final PDFs remain the canonical reviewed outputs; PDF serialization may differ while text, images and links are unchanged.

## Boundaries

Native tests launch disposable local WordPress and temporarily mutate their own fixture. They should never target the charity's production site. The demo account passwords are intentionally published; no production or mail credentials are supplied. Review source/dependency versions and the recorded verification scope before extending this project.
