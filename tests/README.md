# Tests

Run the non-destructive compatibility smoke checks from the plugin repository:

```bash
php tests/compatibility-smoke.php
```

These checks are intentionally static so they can run without a Craft project and without touching asset storage.

For full Craft integration testing, install the plugin into disposable Craft 4.4+ and Craft 5.x test projects with an isolated test volume. Use fixture GIF assets only. Do not point scans, conversions, or cleanup commands at production volumes.

Recommended live regression coverage:

- plugin install and utility registration in Craft 4 and Craft 5
- disabled `convertOnAssetSave` does not enqueue uploads
- GIF upload only enqueues conversion and never converts inline
- failed `gif2webp` leaves the original GIF and relations untouched
- larger WebP output is skipped when `skipLargerWebp` is enabled
- generated animated WebP is validated before relation replacement
- existing same-name WebP siblings are not treated as plugin output
- asset fields on entries and nested Matrix fields retain relations until a valid generated asset exists
- bulk resaves, propagation, drafts, and revisions do not enqueue repair jobs
- duplicate queue jobs do not process the same conversion or cleanup batch concurrently
- unauthorized CP requests cannot queue scans or deletions
- cleanup jobs re-check live relations before soft deletion
- permanent cleanup requires an explicit console `--force=1` with `--hardDelete=1`
