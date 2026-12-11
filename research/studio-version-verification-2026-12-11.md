# Studio source version verification — 11 December 2026

Read-only verification through the connected elcomware GitHub account. No Site/demo source was modified.

## Result

No 0.5.2 is visible in elcomware/wordpress-studio. All 42 component headers across the 14 current branch tips were read. The latest merged main is 0.5.0 at 9c268a9c4f448c6b89cc03110a240ba5cfc83870. The latest newer branch is an unmerged 0.5.1-rc.13 candidate at 2f5909ce898600f77d9d333d2e83f7b5209d31ea. Its source, native SQL and separate-host restore workflows succeeded, but it is not a merged/tagged/released 0.5.2 upgrade.

- Tag refs: zero.
- GitHub releases: zero.
- Open pull requests: zero.
- Search for 0.5.2 in commits and all pull requests: zero hits.

## Branch heads and component versions

Each row's version agrees in packages/base-theme/style.css, packages/site-features/elcomware-site-features.php and packages/studio/elcomware-studio.php.

| Branch | Commit | All three component versions |
| --- | --- | --- |
| `continuation/studio-five-presets-localization` | `4e2df6b148da496de0b5fca8aa560b9013ef6078` | `0.4.4` |
| `continuation/studio-platform-epics` | `f571025c835a0306f7913f13093405b64c400876` | `0.5.0-rc.97` |
| `feat/studio-youth-preview` | `c265c1c8780796351dad89a8587e6e196baa6da7` | `0.4.4` |
| `handoff/studio-alpha-rc84` | `fdf52e612ba39cb3dff7905af005d435a92f42ec` | `0.5.0-rc.84` |
| `handoff/studio-alpha-rc88` | `6af31e12999bc997b332bce8da2aa8148150a87d` | `0.5.0-rc.88` |
| `helper/svg-icon-module` | `ef34c7a276d8cbb5c9586d7db455d9dae0f0fe41` | `0.5.0-rc.1` |
| `helper/svg-library-expansion` | `502c65aeb57e2dedd9ca7021edb4d1fa282e4eb8` | `0.5.0-rc.66` |
| `main` | `9c268a9c4f448c6b89cc03110a240ba5cfc83870` | `0.5.0` |
| `review/auvrell-editorial-home` | `1c4c85ecadb7a9b640fc4ca3add463d223b4851f` | `0.5.0-rc.88` |
| `review/auvrell-gallery-filters` | `683c6d80f48e3235950bd7f7a6fa3a384ae6412d` | `0.5.0-rc.88` |
| `validation/studio-platform-epics-20261210` | `82f4f57e28df6044135911578e4eb30655a7c1b9` | `0.5.0-rc.97` |
| `validation/studio-preset-switch-20261210` | `440f497d49f0c820f5991cce6e01f35d198dfafa` | `0.5.0-rc.97` |
| `validation/studio-release-0.5.0` | `c9f2bce98d14670837c63784735f1f474b6101ca` | `0.5.0` |
| `validation/studio-setup-workspace-20261210` | `2f5909ce898600f77d9d333d2e83f7b5209d31ea` | `0.5.1-rc.13` |

## Newer unmerged candidate

Branch validation/studio-setup-workspace-20261210 is 18 commits ahead of main and zero commits behind. Its tip was committed 11 December 2026 at 10:25:18 UTC. Relevant changes include native editorial feeds, optional playing heroes, in-flow shortcut rails, gallery viewing, privacy footer readiness, and retained-navigation previews on independently restored staging. These are research inputs, not changes adopted in the Polish Abroad demo.

Exact-head successful CI:

- Source: https://github.com/elcomware/wordpress-studio/actions/runs/48763637626
- Native SQL: https://github.com/elcomware/wordpress-studio/actions/runs/48763637625
- Separate-host restore: https://github.com/elcomware/wordpress-studio/actions/runs/48763637563

Source compare: https://github.com/elcomware/wordpress-studio/compare/9c268a9c4f448c6b89cc03110a240ba5cfc83870...2f5909ce898600f77d9d333d2e83f7b5209d31ea

## Direct evidence

- https://api.github.com/repos/elcomware/wordpress-studio/branches?per_page=100
- https://api.github.com/repos/elcomware/wordpress-studio/git/matching-refs/tags/
- https://api.github.com/repos/elcomware/wordpress-studio/releases?per_page=100
- https://api.github.com/repos/elcomware/wordpress-studio/pulls?state=open&per_page=100
- https://github.com/elcomware/wordpress-studio/blob/9c268a9c4f448c6b89cc03110a240ba5cfc83870/packages/site-features/elcomware-site-features.php
- https://github.com/elcomware/wordpress-studio/blob/2f5909ce898600f77d9d333d2e83f7b5209d31ea/packages/studio/elcomware-studio.php

Recommendation: keep the verified 0.5.0 foundation for the existing demo while the parent compares the candidate's relevant presentation behavior. Do not relabel either source as 0.5.2 or silently install an unmerged candidate. If 0.5.2 exists in another checkout/archive, its source and exact artifact must be supplied/located and verified separately.



## Later same-day version refresh

The development branch advanced after the complete source audit. GitHub connector reads of the Base, Site Features and Studio headers now show **0.5.1-rc.15**, with branch tip `e4348aff6baf9fe78b7ea3a41b2a11f310b49b67`. Main Base remains **0.5.0**. This is a focused live header refresh, not a repeat of the complete 42-header audit or proof of CI for the new candidate. The actual reference study remains pinned to rc.13 and the demo runtime remains the verified merged 0.5.0 packages.
