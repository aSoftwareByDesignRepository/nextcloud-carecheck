# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 0.4.5 - 2026-12-17

### Fixed

- trim summaries to app store 128-char XSD limit

### Changed

- resync contract test (architecture-tolerant shell asset check)

## 0.4.4 - 2026-12-17

### Fixed

- resync self-contained dropzone focus ring
- keep widget redaction lock fresh
- complete and fix Chinese (zh_CN/zh_TW) translations
- complete file-picker catalogs and plural metadata
- VerifyDeployedTree guard update + DI factory arity fix
- file-drop picker for photo upload + resynced packs
- allow occ app:remove in UninstallRepairFlow (pack sync)
- sync license companion-device Polish copy
- drop stale *TableCatalog import in UpgradeBackupIntegrityTest
- flip PLAY_LISTED to true — companion is live on Google Play
- autoload runtime Composer dependencies
- heal residual cluster — QR matrix exempt, ext-link hints, notice scoping, translated API literals
- commit regen js mirrors left dirty by brand-literal sweep
- harden snapshot/restore deletes; test guard raises rotation clamp
- keep 'Check Partner' brand literal in all locales
- heal weekday-abbrev canon-format divergences (49 cells, 7 catalogs)
- heal residual es noun cell mutated by usted sweep
- realign 14 catalogs to en key order after suite-msgid re-sort
- heal es noun/plural cells mutated by usted sweep
- heal residual es usted-register cells
- neutral pan-Spanish + usted register in es catalog
- give cck-card the panel recipe + document intentional hooks
- heal fleet-sweep grammar corruption from commit 56ffdf7
- restore msgstrs for 11 generic sibling-phrase msgids in 15 catalogs
- restore color-scheme pins in synced check-shell tokens
- heal de license-page informal 'du' tail to formal donor pack
- re-order all catalogs to en canonical key order
- tr pluralForm header nplurals=1 (runtime arity)
- heal mirror drift + untranslated ru leftovers
- tr single-form plural arrays for transfer-pack msgids
- heal de/en catalogs; field-errors pack resync; test(repair) setAccessible
- checkin response carries visitId + briefing on every path
- unique-index conflict path adjudication — materialize race fix + waiver docs
- canonical n() plurals for transfer report + license pack resync
- restore lowercase 'done' msgid for stop badge status
- resync shared pack to donor head, un-500 license route
- full-bleed sheet counter-rule for dialog.cck-dialog[open]
- re-sync pack sheet rule — element+class dialog.cck-dialog (0,1,1)
- margin:auto on pack dialog — NC core reset uncenters top-layer dialogs
- sync config-transfer pack — schema cache, file-input specificity, sheet clip
- re-render TransferService vs donor tpl — schemaCache per request
- re-render transfer vs donor — 320px clip + localized receipt mode
- re-render transfer.css vs donor head d8c5a2e593 (dialog footer pin)
- sync config-transfer pack — positional t() interpolation

### Added

- transcreate store descriptions + summaries into 13 locales
- deployed-tree gate + app css updates
- declare agentExposure none (suite MCP readiness)
- add Russian (ru) catalog
- license + privacy links in settings sidebar; transfer pack re-sync + plural msgids
- adopt shared license-page pack + dark icon family

### Changed

- sync pending worktree changes
- resync config-transfer
- commit pending worktree changes
- resync app-feedback, config-transfer and support-us consumer copies
- import table catalog in backup integrity test
- localized info.xml + resync file-drop css
- correct hidden file input transfer geometry oracle
- resync config-transfer hidden input cascade
- remove dead upgrade-backup catalog import
- remove punctuation dashes from app-store descriptions
- resync config-transfer disclosure affordance
- resync shared engine (apply locks released post-commit, REPLACE wipe in locked window)
- rewrite ZH-Hant app-store texts (summary/description)
- rewrite ZH app-store texts (summary/description)
- rewrite RU app-store texts (summary/description)
- rewrite TR app-store texts (summary/description)
- rewrite NB app-store texts (summary/description)
- rewrite DA app-store texts (summary/description)
- rewrite SV app-store texts (summary/description)
- rewrite PT app-store texts (summary/description)
- rewrite PL app-store texts (summary/description)
- rewrite IT app-store texts (summary/description)
- rewrite NL app-store texts (summary/description)
- rewrite ES app-store texts (summary/description)
- rewrite FR app-store texts (summary/description)
- rewrite DE+EN app-store texts (summary/description)
- register harmonization — cohort-aligned address forms, key-order sync
- license-page de polish + mirror regen
- re-sync pack drift (config-transfer/license-page/support-us)
- commit pending workspace changes (bulk sync)
- re-sync config-transfer pack — l10nFactory 404 message + l10n-ok annotation
- resync shared packs + l10n regeneration
- resync license-page + config-transfer packs
- preserve pending workspace changes
- commit pending workspace changes (bulk sync)
- use generic phrasing for suite sibling references
- drop no-op setAccessible in UninstallDropTables test
- rewrite store description and refresh screenshots
- define --cck-mono + muted-on-tint tokens (check-shell sync)
- re-sync shared packs (config-transfer, view-components) + l10n catalog regen
- l10n: formal register + identical-gap cleanup, zh_TW vocabulary flip
- re-sync config-transfer pack from _shared donor
- cover #/settings/license in rendered-surface contract
- settings subnav contract — license+privacy links mount real sections
- resync license-page + config-transfer donors
- resync license-page pack to donor head
- e2e coverage for /settings/transfer — surface, flow, zh-Hant
- l10n: catalog transfer-pack strings across all 15 locales + glob locale lists
- pack re-sync — replace-confirm token width (cramped_form_controls)
- l10n: zh-Hant/zh_TW catalog + locale wiring

## Unreleased

### Added

- License settings section — shared license-page pack (apply/clear dialogs,
  device-slot display) on the white-on-slate icon family
- E2E coverage for the license surface and the transfer danger-ink contrast

### Fixed

- License page HTTP 500 — bare `$l->t()` on printf/plural msgids crashed
  `vsprintf`; pack now round-trips argument-bearing strings through the
  sentinel format
- License subnav dead route — `#/settings/license` fell back to general
  because the router section roster omitted `license`
- Transfer danger-ink surfaces resolved a dead `#e9322d` literal; now on
  `--color-error-text` (WCAG AA ≥4.5:1)
- Polish catalog: 'Organisation licencja' kept the German label; now
  'Licencja organizacji' family wording

## 0.4.3 — 2026-11-13

### Added

- Config & data transfer — encrypted test→prod pack with settings page
- Widget-snapshot endpoint wired end-to-end
- Turkish locale; zh_CN and zh-Hant/zh_TW catalogs — complete translations
  across the full language set
- App Store screenshot links in info.xml and refreshed captures

### Fixed

- Deactivated accounts are never offered or assignable
- Suite: bare uid for privacycheck proposeActivity
- Widgets: emit redactionLocked on the openTours feed (D-02 consumer path)
- Intake: archived-client tour planning, device revoke UI, horizon confirm
- Dialogs: full-bleed sheet counter-rule and margin:auto on pack dialogs —
  the NC core reset no longer uncenters top-layer dialogs
- Transfer pack re-sync: per-request schema cache, file-input specificity,
  sheet clip, positional t() interpolation, localized receipt mode
- Select chevrons restored on .cck-team-sel (background-color, not shorthand)

## 0.4.2 — 2026-11-02

### Added

- Suite integration: F12 duty-roster consumer rework with F13 invoice-draft
  push, and F15 privacycheck register proposal with CRM company link

### Fixed

- API routes now return a JSON 500 envelope on unexpected errors, and
  settings saves write an audit record
- Uniform 404/409 wire codes across suite-facing endpoints
- Anchor digests validate SHA-256 length and use DER-safe packing
- Background jobs wired into the upgrade-backup shared-lock contract
- Error banners carry a "Report this problem" mailto link
- Dark-theme accent-ink token; checkbox geometry, typed-ref labels, and
  access-list normalization in intake forms; member row-actions wrap on
  narrow viewports
- l10n fixes and re-sync across nl, sv, nb, pl and other locales

## 0.4.1 — 2026-10

### Security

- Restricted access mode now returns a core 404 page instead of 403 — the
  app's existence is no longer disclosed to non-allowlisted users
- Public share view is anonymous-rate-limited (10 requests / 20 min) —
  bearer-token probing is now throttled instead of unlimited

### Fixed

- Plan publishing is serialized per client inside a transaction, backed by a
  unique `(client_id, revision)` index — concurrent publishes can no longer
  create duplicate published plan versions
- `base_revision` values that are not decimal integers are rejected instead
  of being silently cast

## 0.4.0 — 2026-10

### Added

- Coverage board redesigned: stat tiles (stops planned / needs action /
  uncovered), previous/next-day navigation, today shortcut, uncovered-stop
  callout, per-tour grouped cards with progress
- Filter panels (search + status/qualification) with live result counts on
  clients, members, catalog, tours; status quick-filters on notices
- Mobile card transformation for all list tables (labeled fields, no
  horizontal clipping)
- Client detail section navigation (record / plan / journal / photos /
  exports) with anchored scrolling
- Localized weekday abbreviations and status labels throughout
- Shared Check-family view-component pack (`js/common/view-components.js`,
  `css/common/view-components.css`): stat strips, card grids, filter panels,
  quick-filter pills with roving tabindex, callouts, empty/loading states
- Full locale parity: da, es, fr, it, nb, nl, pl, pt, pt_BR, sv now carry the
  complete catalog (382 keys) — previously ~295
- Repository ship artifacts: README, CHANGELOG, LICENSE, AUTHORS, SECURITY,
  release Makefile, l10n parity/runtime gate scripts

### Changed

- Board progress counts treat `done` and `skipped` as complete
- Create/edit forms moved below lists — find-first flow is no longer buried
- Share links emit absolute route URLs (work behind subdir + index.php
  installs)

### Fixed

- Tour executor references on the board could go stale — `templateNames` now
  refreshes with `loadTours()`
- Member row actions re-bind on every filter re-render
- Settings forms are disabled until first hydration completes — a submit
  during hydration no longer posts empty fields (race)
- l10n JS catalogs no longer emit literally-escaped slashes (`\/` → `/`)
