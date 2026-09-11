# Changelog

## 2.3.0 - 2026-09-11

### Fixed

- Register Utilities with the Craft 5 `Utilities::EVENT_REGISTER_UTILITIES` event while preserving Craft 4 `Utilities::EVENT_REGISTER_UTILITY_TYPES` support.
- Keep automatic asset-save conversion and reference-repair handlers out of console requests so queue workers, migrations, and console resaves do not enqueue unexpected follow-up work.
- Skip automatic reference-repair jobs for drafts, revisions, bulk resaves, and propagation passes.
- Claim conversion records atomically before processing so duplicate queue jobs do not convert the same GIF concurrently.
- Validate generated WebP files before updating conversion records or replacing relations.
- Stop treating same-name WebP sibling assets as plugin-generated output unless the conversion row points to them.
- Guard asset-usage and GIF-usage scan/delete batches with Craft mutexes to prevent duplicate queue jobs from processing the same snapshot batch concurrently.
- Require `--force=1` with console `--hardDelete=1` cleanup commands.

### Changed

- Queue job descriptions now include the relevant asset ID or usage snapshot ID and distinguish soft deletion from permanent deletion.
- Documentation now calls out Craft 4/5 support, conversion safeguards, relation-only reference replacement, cleanup protections, and non-destructive test guidance.

### Added

- Non-destructive compatibility smoke checks in `tests/compatibility-smoke.php`.
