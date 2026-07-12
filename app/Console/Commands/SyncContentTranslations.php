<?php

namespace App\Console\Commands;

use App\Services\LanguageService;
use Illuminate\Console\Command;

class SyncContentTranslations extends Command
{
    protected $signature = 'lang:sync-content';
    protected $description = 'Sync all existing content blocks, menus, and models to locale JSON files, filling missing translations with English';

    public function handle(LanguageService $languageService): int
    {
        $this->info('Syncing all models to translation files...');
        $synced = $languageService->scanAll();
        $this->info("Synced " . count($synced) . " translation keys.");

        $this->info('Filling missing translations from English...');
        $filled = $languageService->fillMissingFromEnglish();
        $this->info("Filled {$filled} missing translations.");

        foreach (['de', 'fr', 'it', 'ru'] as $locale) {
            $missing = $languageService->getMissingKeys($locale);
            $this->info("{$locale}: " . count($missing) . " missing keys remaining.");
        }

        $this->info('Done.');
        return Command::SUCCESS;
    }
}
