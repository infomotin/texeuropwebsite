<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class TranslationScanner
{
    protected array $locales = ['ru', 'de', 'fr', 'it'];

    public function __construct(
        protected LanguageService $languageService
    ) {}

    public function getLocales(): array
    {
        return $this->locales;
    }

    public function findUntranslated(?string $targetLocale = null): array
    {
        $enKeys = $this->languageService->getKeys('en');
        $results = [];

        $locales = $targetLocale ? [$targetLocale] : $this->locales;

        foreach ($locales as $locale) {
            $localeKeys = $this->languageService->getKeys($locale);
            $untranslated = [];

            foreach ($enKeys as $key => $enValue) {
                if (empty($enValue)) continue;

                $localeValue = $localeKeys[$key] ?? null;

                $isUntranslated = $localeValue === null
                    || $localeValue === ''
                    || $localeValue === $enValue;

                if ($isUntranslated) {
                    $untranslated[] = [
                        'key' => $key,
                        'en' => $enValue,
                        'current' => $localeValue ?? '',
                    ];
                }
            }

            $results[$locale] = $untranslated;
        }

        return $results;
    }

    public function countUntranslated(?string $targetLocale = null): array
    {
        $results = $this->findUntranslated($targetLocale);
        $counts = [];
        foreach ($results as $locale => $items) {
            $counts[$locale] = count($items);
        }
        return $counts;
    }

    public function getTranslatedCount(?string $targetLocale = null): array
    {
        $enKeys = $this->languageService->getKeys('en');
        $results = [];

        $locales = $targetLocale ? [$targetLocale] : $this->locales;

        foreach ($locales as $locale) {
            $localeKeys = $this->languageService->getKeys($locale);
            $count = 0;
            foreach ($enKeys as $key => $enValue) {
                if (empty($enValue)) continue;
                $localeValue = $localeKeys[$key] ?? null;
                if ($localeValue !== null && $localeValue !== '' && $localeValue !== $enValue) {
                    $count++;
                }
            }
            $results[$locale] = $count;
        }

        return $results;
    }

    public function getReport(): array
    {
        $report = [];
        $untranslated = $this->findUntranslated();
        $translated = $this->getTranslatedCount();

        foreach ($this->locales as $locale) {
            $report[$locale] = [
                'locale' => $locale,
                'total_keys' => count($this->languageService->getKeys('en')),
                'translated' => $translated[$locale] ?? 0,
                'untranslated' => count($untranslated[$locale] ?? []),
                'items' => array_slice($untranslated[$locale] ?? [], 0, 20),
            ];
        }

        return $report;
    }
}
