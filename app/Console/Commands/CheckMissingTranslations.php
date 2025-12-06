<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CheckMissingTranslations extends Command
{
    protected $signature = 'translations:find-missing {--locale=cs} {--clean : Display clean output without file paths}';
    protected $description = 'Find all untranslated strings for a specific locale';

    private $translationKeys = [];
    private $existingTranslations = [];
    private $locale;

    public function handle()
    {
        $this->locale = $this->option('locale');
        $this->info("Scanning for missing translations in locale: {$this->locale}");

        // Load existing translations
        $this->loadExistingTranslations();

        // Scan directories for translation keys
        $this->scanDirectory(app_path());
        $this->scanDirectory(resource_path('views'));

        // Find missing translations
        $missing = $this->findMissingTranslations();

        // Display results
        if ($this->option('clean')) {
            $this->displayCleanResults($missing);
        } else {
            $this->displayResults($missing);
        }

        return 0;
    }

    private function loadExistingTranslations()
    {
        $langPath = lang_path();

        // Load JSON translations (cs.json)
        $jsonFile = $langPath . "/{$this->locale}.json";
        if (File::exists($jsonFile)) {
            $jsonTranslations = json_decode(File::get($jsonFile), true);
            $this->existingTranslations = array_merge($this->existingTranslations, $jsonTranslations ?? []);
        }

        // Load PHP translations (cs/*.php)
        $phpDir = $langPath . "/{$this->locale}";
        if (File::isDirectory($phpDir)) {
            $files = File::files($phpDir);
            foreach ($files as $file) {
                $filename = $file->getFilenameWithoutExtension();
                $translations = include $file->getPathname();

                if (is_array($translations)) {
                    $this->flattenTranslations($translations, $filename);
                }
            }
        }
    }

    private function flattenTranslations($translations, $prefix = '')
    {
        foreach ($translations as $key => $value) {
            $fullKey = $prefix ? "{$prefix}.{$key}" : $key;

            if (is_array($value)) {
                $this->flattenTranslations($value, $fullKey);
            } else {
                $this->existingTranslations[$fullKey] = $value;
            }
        }
    }

    private function scanDirectory($directory)
    {
        if (!File::isDirectory($directory)) {
            return;
        }

        $files = File::allFiles($directory);

        foreach ($files as $file) {
            $extension = $file->getExtension();

            // Only scan PHP and Blade files
            if (!in_array($extension, ['php'])) {
                continue;
            }

            $content = File::get($file->getPathname());
            $this->extractTranslationKeys($content, $file->getPathname());
        }
    }

    private function extractTranslationKeys($content, $filepath)
    {
        // Patterns to match translation functions
        $patterns = [
            // __('key') or __("key")
            "/__\(['\"]([^'\"]+)['\"]\)/",
            // trans('key') or trans("key")
            "/trans\(['\"]([^'\"]+)['\"]\)/",
            // @lang('key') in Blade
            "/@lang\(['\"]([^'\"]+)['\"]\)/",
            // Lang::get('key')
            "/Lang::get\(['\"]([^'\"]+)['\"]\)/",
            // trans_choice('key')
            "/trans_choice\(['\"]([^'\"]+)['\"]/",
        ];

        foreach ($patterns as $pattern) {
            preg_match_all($pattern, $content, $matches);

            if (!empty($matches[1])) {
                foreach ($matches[1] as $key) {
                    if (!isset($this->translationKeys[$key])) {
                        $this->translationKeys[$key] = [];
                    }
                    $this->translationKeys[$key][] = $filepath;
                }
            }
        }
    }

    private function findMissingTranslations()
    {
        $missing = [];

        foreach ($this->translationKeys as $key => $files) {
            // Check if it's a JSON translation (no dot notation)
            if (strpos($key, '.') === false) {
                if (!isset($this->existingTranslations[$key])) {
                    $missing[$key] = $files;
                }
            } else {
                // Check PHP translations (dot notation)
                if (!isset($this->existingTranslations[$key])) {
                    $missing[$key] = $files;
                }
            }
        }

        return $missing;
    }

    private function displayResults($missing)
    {
        if (empty($missing)) {
            $this->info("✓ No missing translations found for locale: {$this->locale}");
            return;
        }

        $this->error("✗ Found " . count($missing) . " missing translations:");
        $this->newLine();

        // Group by translation file
        $jsonKeys = [];
        $phpKeys = [];

        foreach ($missing as $key => $files) {
            if (strpos($key, '.') === false) {
                $jsonKeys[$key] = $files;
            } else {
                $phpKeys[$key] = $files;
            }
        }

        // Display JSON translations
        if (!empty($jsonKeys)) {
            $this->warn("=== JSON Translations ({$this->locale}.json) ===");
            foreach ($jsonKeys as $key => $files) {
                $this->line("  '{$key}': '{$key}',");
                $this->comment("    Used in: " . implode(', ', array_unique($files)));
            }
            $this->newLine();
        }

        // Display PHP translations grouped by file
        if (!empty($phpKeys)) {
            $grouped = [];
            foreach ($phpKeys as $key => $files) {
                $parts = explode('.', $key);
                $file = array_shift($parts);
                $grouped[$file][] = ['key' => implode('.', $parts), 'full' => $key, 'files' => $files];
            }

            $this->warn("=== PHP Translations ===");
            foreach ($grouped as $file => $keys) {
                $this->info("  File: {$this->locale}/{$file}.php");
                foreach ($keys as $item) {
                    $this->line("    '{$item['key']}' => '',");
                    $this->comment("      Full key: {$item['full']}");
                    $this->comment("      Used in: " . implode(', ', array_unique($item['files'])));
                }
                $this->newLine();
            }
        }
    }

    private function displayCleanResults($missing)
    {
        if (empty($missing)) {
            $this->info("✓ No missing translations found for locale: {$this->locale}");
            return;
        }

        $this->error("Found " . count($missing) . " missing translations:");
        $this->newLine();

        // Group by translation file
        $jsonKeys = [];
        $phpKeys = [];

        foreach ($missing as $key => $files) {
            if (strpos($key, '.') === false) {
                $jsonKeys[] = $key;
            } else {
                $phpKeys[$key] = explode('.', $key);
            }
        }

        // Display JSON translations
        if (!empty($jsonKeys)) {
            $this->info("File: {$this->locale}.json");
            foreach ($jsonKeys as $key) {
                $this->line("  '{$key}': '{$key}',");
            }
            $this->newLine();
        }

        // Display PHP translations grouped by file
        if (!empty($phpKeys)) {
            $grouped = [];
            foreach ($phpKeys as $fullKey => $parts) {
                $file = array_shift($parts);
                $grouped[$file][] = implode('.', $parts);
            }

            foreach ($grouped as $file => $keys) {
                $this->info("File: {$this->locale}/{$file}.php");
                foreach ($keys as $key) {
                    $this->line("  '{$key}' => '',");
                }
                $this->newLine();
            }
        }
    }
}
