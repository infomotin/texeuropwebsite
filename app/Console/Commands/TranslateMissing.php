<?php

namespace App\Console\Commands;

use App\Services\AutoTranslator;
use App\Services\LanguageService;
use App\Services\TranslationScanner;
use Illuminate\Console\Command;

class TranslateMissing extends Command
{
    protected $signature = 'lang:translate-missing
        {locale? : Target locale (ru/de/fr/it). Omit to translate all.}
        {--dry-run : Scan and report only, no actual translation.}
        {--key= : Translate a specific key only.}';

    protected $description = 'Scan for untranslated content and auto-translate from English using Google Translate';

    public function handle(TranslationScanner $scanner, AutoTranslator $translator): int
    {
        $locale = $this->argument('locale');
        $dryRun = $this->option('dry-run');
        $specificKey = $this->option('key');

        if ($specificKey) {
            return $this->translateSingleKey($scanner, $translator, $specificKey);
        }

        if ($dryRun) {
            return $this->runDryScan($scanner, $locale);
        }

        return $this->runTranslation($scanner, $translator, $locale);
    }

    protected function runDryScan(TranslationScanner $scanner, ?string $targetLocale = null): int
    {
        $report = $targetLocale
            ? [$targetLocale => $scanner->getReport()[$targetLocale] ?? []]
            : $scanner->getReport();

        $this->info('=== Translation Scan Report ===');
        $this->newLine();

        foreach ($report as $locale => $data) {
            $this->line(" <fg=bright-blue>{$data['locale']}</>");
            $this->line("   Total keys:   {$data['total_keys']}");
            $this->line("   Translated:   <fg=green>{$data['translated']}</>");
            $this->line("   Untranslated: <fg=yellow>{$data['untranslated']}</>");

            if (!empty($data['items'])) {
                $this->line("   Sample untranslated:");
                foreach ($data['items'] as $item) {
                    $key = $item['key'];
                    $val = mb_substr($item['en'], 0, 60);
                    $this->line("     - {$key}: \"{$val}\"");
                }
            }
            $this->newLine();
        }

        $this->info('Run without --dry-run to auto-translate.');

        return Command::SUCCESS;
    }

    protected function runTranslation(TranslationScanner $scanner, AutoTranslator $translator, ?string $locale): int
    {
        if ($locale) {
            $this->info("Translating {$locale}...");
            $results = [$locale => $translator->translateLocale($locale, function (int $current, int $total, string $key, ?string $result) {
                $status = $result ? '✓' : '✗';
                $this->output->write("\r  [{$current}/{$total}] {$status} {$key}" . str_repeat(' ', 20));
            })];
            $this->newLine();
        } else {
            $this->info('Translating all missing locales...');
            $results = $translator->translateAll(function (int $current, int $total, string $key, ?string $result) {
                $status = $result ? '✓' : '✗';
                $this->output->write("\r  [{$current}/{$total}] {$status} {$key}" . str_repeat(' ', 20));
            });
            $this->newLine();
        }

        $this->newLine();
        $this->info('=== Translation Results ===');

        $totalTranslated = 0;
        $totalFailed = 0;

        foreach ($results as $loc => $data) {
            $this->line(" <fg=bright-blue>{$loc}</>");
            $this->line("   Total:     {$data['total']}");
            $this->line("   ✓ Translated: <fg=green>{$data['translated']}</>");
            $this->line("   ✗ Failed:     <fg=red>{$data['failed']}</>");
            $totalTranslated += $data['translated'];
            $totalFailed += $data['failed'];
        }

        $this->newLine();
        $this->line("Total translated: <fg=green>{$totalTranslated}</>");
        $this->line("Total failed:     <fg=red>{$totalFailed}</>");

        return Command::SUCCESS;
    }

    protected function translateSingleKey(TranslationScanner $scanner, AutoTranslator $translator, string $key): int
    {
        $enValue = app(LanguageService::class)->getKey($key, 'en');
        if (!$enValue) {
            $this->error("Key '{$key}' not found in en.json");
            return Command::FAILURE;
        }

        $this->info("Translating key: {$key}");
        $this->line("  EN: \"{$enValue}\"");

        $results = $translator->translateKey($key, $enValue);

        foreach ($results as $locale => [$status, $value]) {
            if ($status === 'translated') {
                $this->line("  <fg=green>✓ {$locale}: \"{$value}\"</>");
            } elseif ($status === 'skipped') {
                $this->line("  <fg=yellow>− {$locale}: skipped (already translated: \"{$value}\")</>");
            } else {
                $this->line("  <fg=red>✗ {$locale}: translation failed</>");
            }
        }

        return Command::SUCCESS;
    }
}
