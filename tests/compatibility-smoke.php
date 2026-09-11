#!/usr/bin/env php
<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$failures = [];

$assert = static function (bool $condition, string $message) use (&$failures): void {
    if (!$condition) {
        $failures[] = $message;
    }
};

$read = static function (string $path) use ($root): string {
    $contents = file_get_contents($root . DIRECTORY_SEPARATOR . $path);

    if ($contents === false) {
        throw new RuntimeException(sprintf('Could not read %s.', $path));
    }

    return $contents;
};

$composer = json_decode($read('composer.json'), true, flags: JSON_THROW_ON_ERROR);
$plugin = $read('src/StorageOptimizer.php');
$conversions = $read('src/services/Conversions.php');
$assetUsage = $read('src/services/AssetUsage.php');
$gifUsage = $read('src/services/Insights.php');
$assetUsageCommand = $read('src/console/controllers/AssetUsageController.php');
$gifUsageCommand = $read('src/console/controllers/InsightsController.php');

$assert(($composer['require']['craftcms/cms'] ?? '') === '^4.4 || ^5.0', 'Composer must support Craft CMS ^4.4 || ^5.0.');
$assert(($composer['require']['php'] ?? '') === '>=8.0.2', 'Composer must require PHP >=8.0.2.');
$assert(($composer['extra']['handle'] ?? '') === 'storage-optimizer', 'Craft plugin handle must remain storage-optimizer.');

$assert(str_contains($plugin, 'EVENT_REGISTER_UTILITIES'), 'Craft 5 utility registration event must be present.');
$assert(str_contains($plugin, 'EVENT_REGISTER_UTILITY_TYPES'), 'Craft 4 utility registration event must be present.');
$assert(str_contains($plugin, 'isConsoleRequest()'), 'Automatic save hooks must be disabled for console requests.');
$assert(str_contains($plugin, 'ElementHelper::isDraftOrRevision'), 'Automatic reference repair must skip drafts and revisions.');
$assert(str_contains($plugin, '$element->resaving') && str_contains($plugin, '$element->propagating'), 'Automatic reference repair must skip resaves and propagation.');

$assert(str_contains($conversions, 'claimRecordForProcessing'), 'Conversion jobs must claim records before processing.');
$assert(str_contains($conversions, 'STATUS_PROCESSING'), 'Conversion processing state must be explicit.');
$assert(str_contains($conversions, 'validateWebpOutput'), 'Generated WebP files must be validated before record updates.');
$assert(str_contains($conversions, 'webpFileLooksValid'), 'Generated WebP files must be checked for a RIFF/WEBP container.');
$assert(!str_contains($conversions, 'function findOutputAssetForSource'), 'Same-name sibling WebP assets must not be trusted as generated output.');

$assert(str_contains($assetUsage, 'getMutex()->acquire') && str_contains($assetUsage, 'storage-optimizer:asset-scan'), 'Asset usage scan/delete batches must use Craft mutex guards.');
$assert(str_contains($gifUsage, 'getMutex()->acquire') && str_contains($gifUsage, 'storage-optimizer:gif-scan'), 'GIF usage scan/delete batches must use Craft mutex guards.');

$assert(str_contains($assetUsageCommand, 'Permanent deletion requires --force=1'), 'Ghost hard-delete command must require --force=1.');
$assert(str_contains($gifUsageCommand, 'Permanent deletion requires --force=1'), 'Unused GIF hard-delete command must require --force=1.');

if (!empty($failures)) {
    fwrite(STDERR, "Storage Optimizer compatibility smoke checks failed:\n");

    foreach ($failures as $failure) {
        fwrite(STDERR, sprintf("- %s\n", $failure));
    }

    exit(1);
}

echo "Storage Optimizer compatibility smoke checks passed.\n";
