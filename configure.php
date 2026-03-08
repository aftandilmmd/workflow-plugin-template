#!/usr/bin/env php
<?php

/*
 * Spatie-style interactive configuration script.
 *
 * Usage:  php configure.php
 *
 * It will ask you a few questions, replace all placeholders,
 * rename files, and then delete itself.
 */

$fields = [];

$fields['vendor_name']      = ask('Vendor name (e.g. acme)');
$fields['plugin_name']      = ask('Plugin name (e.g. workflow-slack)');
$fields['vendor_namespace']  = ask('Vendor namespace (e.g. Acme)');
$fields['plugin_namespace']  = ask('Plugin namespace (e.g. WorkflowSlack)');
$fields['plugin_label']      = ask('Plugin display name (e.g. Slack Integration)');
$fields['author_name']       = ask('Author name', getGitConfig('user.name'));
$fields['author_email']      = ask('Author email', getGitConfig('user.email'));
$fields['plugin_description'] = ask('Plugin description', "A workflow automation plugin for Laravel.");

confirm("
------------------------------------------------------
  Vendor:      {$fields['vendor_name']}
  Plugin:      {$fields['plugin_name']}
  Namespace:   {$fields['vendor_namespace']}\\{$fields['plugin_namespace']}
  Label:       {$fields['plugin_label']}
  Author:      {$fields['author_name']} <{$fields['author_email']}>
  Description: {$fields['plugin_description']}
------------------------------------------------------

Proceed?");

// -- Replacements (order matters: longer patterns first) -------------------

$replacements = [
    'VendorName\\WorkflowPluginName' => "{$fields['vendor_namespace']}\\{$fields['plugin_namespace']}",
    'VendorName\\\\WorkflowPluginName' => "{$fields['vendor_namespace']}\\\\{$fields['plugin_namespace']}",
    'vendor-name/workflow-plugin-name' => "{$fields['vendor_name']}/{$fields['plugin_name']}",
    'WorkflowPluginName' => $fields['plugin_namespace'],
    'VendorName' => $fields['vendor_namespace'],
    'vendor-name' => $fields['vendor_name'],
    'workflow-plugin-name' => $fields['plugin_name'],
    'My Workflow Plugin' => $fields['plugin_label'],
    'My Action' => $fields['plugin_label'] . ' Action',
    'My Trigger' => $fields['plugin_label'] . ' Trigger',
    'My API Credentials' => $fields['plugin_label'] . ' Credentials',
    'A workflow automation plugin for Laravel.' => $fields['plugin_description'],
    'Your Name' => $fields['author_name'],
    'you@example.com' => $fields['author_email'],
];

// -- Process files ---------------------------------------------------------

$files = allFiles(__DIR__);

foreach ($files as $file) {
    $contents = file_get_contents($file);
    $original = $contents;

    foreach ($replacements as $search => $replace) {
        $contents = str_replace($search, $replace, $contents);
    }

    if ($contents !== $original) {
        file_put_contents($file, $contents);
        output("  Updated: " . relativePath($file));
    }
}

// -- Rename node key placeholders in specific files -------------------------

$nodeKey = str_replace('-', '_', str_replace('workflow-', '', $fields['plugin_name']));
$nodeKey = preg_replace('/[^a-z0-9_]/', '_', strtolower($nodeKey));

replaceInAllFiles('my_action', $nodeKey . '_action');
replaceInAllFiles('my_trigger', $nodeKey . '_trigger');
replaceInAllFiles('my_api', $nodeKey . '_api');
replaceInAllFiles('my-plugin', $fields['plugin_name']);

// -- Update README ----------------------------------------------------------

$readmePath = __DIR__ . '/README.md';
$readme = <<<MD
# {$fields['plugin_label']}

{$fields['plugin_description']}

## Installation

```bash
composer require {$fields['vendor_name']}/{$fields['plugin_name']}
```

Nodes appear in the editor palette automatically via Laravel's package auto-discovery.

## Testing

```bash
./vendor/bin/pest
```

## License

MIT
MD;

file_put_contents($readmePath, $readme);
output("  Replaced: README.md");

// -- Clean up --------------------------------------------------------------

unlink(__FILE__);
output("\n  Removed: configure.php");

output("\n✅ Done! Your plugin is ready.\n");

// ==========================================================================
// Helper functions
// ==========================================================================

function ask(string $question, string $default = ''): string
{
    $defaultHint = $default !== '' ? " [{$default}]" : '';
    echo "\n  {$question}{$defaultHint}: ";
    $answer = trim(fgets(STDIN));

    return $answer !== '' ? $answer : $default;
}

function confirm(string $message): void
{
    echo $message . ' [y/N] ';
    $answer = strtolower(trim(fgets(STDIN)));

    if ($answer !== 'y') {
        echo "\n  Aborted.\n";
        exit(1);
    }
}

function output(string $message): void
{
    echo $message . "\n";
}

function getGitConfig(string $key): string
{
    return trim(shell_exec("git config {$key}") ?? '');
}

function relativePath(string $path): string
{
    return str_replace(__DIR__ . '/', '', $path);
}

function allFiles(string $directory): array
{
    $files = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
    );

    foreach ($iterator as $file) {
        if ($file->isFile()
            && ! str_contains($file->getPathname(), '/.git/')
            && ! str_contains($file->getPathname(), '/vendor/')
            && $file->getFilename() !== 'configure.php'
        ) {
            $files[] = $file->getPathname();
        }
    }

    return $files;
}

function replaceInAllFiles(string $search, string $replace): void
{
    foreach (allFiles(__DIR__) as $file) {
        $contents = file_get_contents($file);
        $updated = str_replace($search, $replace, $contents);

        if ($contents !== $updated) {
            file_put_contents($file, $updated);
            output("  Updated: " . relativePath($file));
        }
    }
}
