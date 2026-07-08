<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AutoTranslator
{
    protected array $languageMap = [
        'ru' => 'ru',
        'de' => 'de',
        'fr' => 'fr',
        'it' => 'it',
    ];

    protected int $timeout = 10;

    protected int $maxRetries = 2;

    public function __construct(
        protected LanguageService $languageService,
        protected TranslationScanner $scanner
    ) {}

    public function translateText(string $text, string $targetLocale): ?string
    {
        if (empty(trim($text))) return null;

        $target = $this->languageMap[$targetLocale] ?? $targetLocale;

        for ($attempt = 0; $attempt <= $this->maxRetries; $attempt++) {
            try {
                $response = Http::timeout($this->timeout)
                    ->withOptions(['verify' => false])
                    ->get('https://translate.googleapis.com/translate_a/single', [
                        'client' => 'gtx',
                        'sl' => 'en',
                        'tl' => $target,
                        'dt' => 't',
                        'q' => $text,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data[0][0][0])) {
                        $translated = $data[0][0][0];
                        if ($translated !== $text) {
                            return $translated;
                        }
                    }
                }
                break;
            } catch (\Exception $e) {
                if ($attempt === $this->maxRetries) {
                    return null;
                }
                usleep(500000);
            }
        }

        return null;
    }

    public function translateLocale(string $targetLocale, ?callable $progress = null): array
    {
        $untranslated = $this->scanner->findUntranslated($targetLocale);
        $items = $untranslated[$targetLocale] ?? [];

        $results = [
            'locale' => $targetLocale,
            'total' => count($items),
            'translated' => 0,
            'failed' => 0,
            'skipped' => 0,
        ];

        foreach ($items as $index => $item) {
            $translated = $this->translateText($item['en'], $targetLocale);

            if ($translated !== null) {
                $this->languageService->updateKey($item['key'], $translated, $targetLocale);
                $results['translated']++;
            } else {
                $results['failed']++;
            }

            if ($progress) {
                $progress($index + 1, $results['total'], $item['key'], $translated);
            }

            usleep(200000);
        }

        return $results;
    }

    public function translateAll(?callable $progress = null): array
    {
        $results = [];
        foreach ($this->scanner->getLocales() as $locale) {
            $results[$locale] = $this->translateLocale($locale, $progress);
        }
        return $results;
    }

    public function translateKey(string $key, string $enValue): array
    {
        $results = [];
        foreach ($this->scanner->getLocales() as $locale) {
            $existing = $this->languageService->getKey($key, $locale);
            if ($existing !== null && $existing !== '' && $existing !== $enValue) {
                $results[$locale] = ['skipped', $existing];
                continue;
            }
            $translated = $this->translateText($enValue, $locale);
            if ($translated !== null) {
                $this->languageService->updateKey($key, $translated, $locale);
                $results[$locale] = ['translated', $translated];
            } else {
                $results[$locale] = ['failed', null];
            }
            usleep(200000);
        }
        return $results;
    }
}
