# CODESRIA reuse audit for Polish Abroad

Read-only GitHub review, 11 December 2026. This is an internal working note, not a runtime certification.

## Verified references

- Repository: https://github.com/elcomware/codesria-identity-wordpress (public, default main).
- main: `d0f3667e9cb089acd50737ef8948ea63fc53ce52`.
- codex/brand-assets: `c8f4ad65df5f2c807711aa7f3359d6b600878177`.
- codex/submission-pack: `4b0056e3c89b550ddb35697ef75aaad40aedc672`.
- Repository is large (GitHub reports ~2.5 GB); do not clone the bundled WordPress core and captured CODESRIA media merely to reuse a small template.

## Architecture and fit

The current main implementation comprises the CODESRIA Scholar theme and CODESRIA Institutional plugin 1.5.0. The plugin owns data, permissions, forms, languages, announcements, import and staff workspace. The theme owns layout, navigation, type and presentation. Sign-in, roles, editor, media and revisions use WordPress.

Actual registered content types: programmes, opportunities, publications, events, people and media stories; ordinary pages/posts also participate in multilingual content. The plugin loads all modules in dependency order. Its own bespoke multilingual engine supports linked translations, drafts/review/publish, source-change detection, XLIFF/JSON exchange, SEO metadata, language-specific sitemaps and terms/media metadata. The seeded and tested language family is EN/FR/PT/AR; Polish is an additional configured/tested language task, not already supplied Polish content. The custom staff workspace is English only in the reviewed architecture note.

Main also contains event registration with places/cancellation/retention/export/erasure, a numbered enquiries store with states/notes/history, newsletter subscriptions, announcements, media folders, redirects, two-step administrator login and a dashboard skin. This is a substantial institutional research platform. Polish Abroad's stated website needs can be met with a much smaller implementation.

Useful extension points include cr_language_registry, cr_translatable_types, cr_shared_fields, cr_translation_providers, cr_brand_tokens, cr_dashboard_skin and workspace screen/action interfaces. However, CODESRIA names, seed data, programme keys, content models and template assumptions remain embedded. Copying the whole package and changing colours/logo would expose irrelevant functionality and inherited CODESRIA content; this is not a clean one-click charity preset.

Recommendation: do not sell a full CODESRIA clone. Reuse proven techniques and carefully selected neutral components, with a separate Polish Abroad theme/content configuration, native WordPress editor/roles and only required page/news/event/contact features. If using the custom multilingual engine, budget and test Polish locale, translated URLs, form messages, search, language switching, missing translations and volunteer editing. Prefer the simpler stable Elcomware Studio path if its separate audit supports it; do not adopt unstable preset-switching/admin installers merely for this client.

Primary code evidence:

- https://github.com/elcomware/codesria-identity-wordpress/blob/d0f3667e9cb089acd50737ef8948ea63fc53ce52/codesria-delivery/docs/architecture.md
- https://github.com/elcomware/codesria-identity-wordpress/blob/d0f3667e9cb089acd50737ef8948ea63fc53ce52/codesria-delivery/wordpress/wp-content/plugins/codesria-institutional/codesria-institutional.php
- https://github.com/elcomware/codesria-identity-wordpress/blob/d0f3667e9cb089acd50737ef8948ea63fc53ce52/codesria-delivery/wordpress/wp-content/plugins/codesria-institutional/includes/content-model.php
- https://github.com/elcomware/codesria-identity-wordpress/blob/d0f3667e9cb089acd50737ef8948ea63fc53ce52/codesria-delivery/wordpress/wp-content/plugins/codesria-institutional/includes/i18n.php

## Saved verification and material limits

The latest read test report records 190/190 plugin checks on SQLite and 190/190 on a private MariaDB instance, 26 browser cases, 6 language cases, 17/17 Language Manager admin checks and 38/38 translation workflow checks. These are saved repository receipts, not checks rerun during this audit. It expressly excludes hosted staging, physical devices, screen-reader testing, penetration testing and restoring backups on client infrastructure. Browser receipts bind to source hashes and an earlier report revision; they must not be asserted as a newly verified complete latest commit. Local homepage Lighthouse performance was reported 81–82 against an 85 target in continuation notes.

- https://github.com/elcomware/codesria-identity-wordpress/blob/d0f3667e9cb089acd50737ef8948ea63fc53ce52/codesria-delivery/docs/test-report.md
- https://github.com/elcomware/codesria-identity-wordpress/blob/d0f3667e9cb089acd50737ef8948ea63fc53ce52/docs/CONTINUATION.md

## What exists in the brand pack

The active baseline brand/templates contains letterheads and report templates in DOCX/PDF, business cards, certificates, publication covers, 8-slide presentation templates in PPTX/PDF with editable charts/tables, posters, badges, roll-ups, social formats and HTML email signature. The repository distinguishes recovery, rebuilt files, owner design approval and institutional/printer acceptance. Microsoft Office, mail-client and Photoshop acceptance is not fully established.

The larger incoming set on codex/brand-assets is substantially ahead of main for print/Office applications. The current continuation describes 144 pattern tiles plus programme tiles/bands/corners, certificate and seal proposals, stationery, event graphics, publication covers/interiors, a 30-layout presentation candidate, social artboards and merchandise. Many are source-stage SVG/native candidates with pending full exports, render review, printer/supplier proof and manifest reconciliation. Do not state that this entire pack is already accepted/finished and only needs a logo swap.

Latest pattern refit has 23 revised SVG frames, 9 native DOCX files and 6 PPTX decks preserving 136 layouts. CRC/XML checks passed, but full Word/PowerPoint rendering and visual acceptance remain pending. A mature email signature v2 contains 16 desktop/stacked preview HTML files, 8 HTML fragments, plain-text fallbacks and an editable signature-editor.html; this is a practical neutral mechanism to adapt, after replacing every brand/personal field and validating actual email use.

Primary brand references:

- https://github.com/elcomware/codesria-identity-wordpress/blob/d0f3667e9cb089acd50737ef8948ea63fc53ce52/codesria-delivery/brand/README.md
- https://github.com/elcomware/codesria-identity-wordpress/blob/d0f3667e9cb089acd50737ef8948ea63fc53ce52/codesria-delivery/brand/ASSET-STATUS.json
- https://github.com/elcomware/codesria-identity-wordpress/blob/c8f4ad65df5f2c807711aa7f3359d6b600878177/codesria-delivery/brand/incoming/codex-2026-12/NON-CINEMATIC-CONTINUATION.md
- https://github.com/elcomware/codesria-identity-wordpress/blob/c8f4ad65df5f2c807711aa7f3359d6b600878177/codesria-delivery/brand/incoming/codex-2026-12/pattern-refit/v1/README.md
- https://github.com/elcomware/codesria-identity-wordpress/tree/c8f4ad65df5f2c807711aa7f3359d6b600878177/codesria-delivery/brand/incoming/codex-2026-12/templates/email-signature/v2

## Appropriate reuse

Reusable: template geometry, export/generation machinery, typography/token architecture, neutral utility icons where licensed, simple patterns redrawn for this organisation, editable charts/tables, image placeholders and email layout mechanics. Useful generator sources are workbench/build_office_documents.py, workbench/build-presentations.py, incoming/templates/letterhead/docx/build-letterhead-docx.py, incoming/templates/presentation/pptx/build-staff-presentations.py, incoming/presentation-packs/shared/build-infographics.mjs and incoming/templates/email-signature/v2/build-signatures.mjs.

Replace completely: CODESRIA and AFRIAK emblems, Africa maps, programme identities/wording, heritage motifs that depend on that identity, CODESRIA photographs/research/articles, contact details, institutional claims and sample numbers. Public GitHub visibility does not license all these assets. README and package headers license custom software GPL-2.0-or-later; institutional marks, photos, fonts and third-party software retain separate rights/attribution. Keep required notices for copied code and review the specific asset provenance before reusing artwork. User-owned template machinery is not the same as a right to pass one institution's identity to another.

## Proposal packaging recommendation

Lead with a clear, volunteer-friendly bilingual website deliverable. Include a tightly bounded coordinated starter communication kit: approved logo cleanup/variants (or a clearly optional new concept), A4 letterhead, email signature, event poster, two social sizes and a short slide template. Larger publication/certificate/signage/merchandise families should be an explicitly staged option or bounded complimentary adaptation list, not an unlimited promise within £3,500. Describe draft concept samples as proposed and subject to approval. Use existing Polish Abroad identity until they choose a refresh; no implication that a new mark or branding purchase is already required.
