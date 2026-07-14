<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TranslationLog;
use App\Services\AutoTranslator;
use App\Services\LanguageService;
use App\Services\TranslationScanner;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    protected LanguageService $languageService;

    public function __construct(
        LanguageService $languageService,
        protected TranslationScanner $scanner,
        protected AutoTranslator $autoTranslator,
    ) {
        $this->languageService = $languageService;
    }

    public function index(Request $request)
    {
        $tab = $request->get('tab', 'translations');
        $locale = $request->get('locale', 'en');
        $search = $request->get('search', '');

        $keys = $this->languageService->getKeys($locale);
        if ($search) {
            $keys = $this->languageService->searchKeys($search, $locale);
        }

        $locales = $this->languageService->getLocales();
        $allKeys = [];

        foreach ($keys as $key => $value) {
            $translations = [];
            foreach ($locales as $loc) {
                $langKeys = $this->languageService->getKeys($loc);
                $translations[$loc] = $langKeys[$key] ?? '';
            }
            $allKeys[] = [
                'key' => $key,
                'translations' => $translations,
            ];
        }

        $missingCount = 0;
        foreach ($locales as $loc) {
            if ($loc !== 'en') {
                $missingCount += count($this->languageService->getMissingKeys($loc));
            }
        }

        $logs = TranslationLog::with('user')
            ->recent(100)
            ->get();

        $rawStats = TranslationLog::getModelStats();
        $modelStats = [];
        foreach ($rawStats as $stat) {
            $total = $stat['total'];
            $translated = 0;
            foreach (array_diff($locales, ['en']) as $loc) {
                $localeKeys = $this->languageService->getKeys($loc);
                foreach ($stat['keys'] as $k) {
                    if (!empty($localeKeys[$k])) $translated++;
                }
            }
            $langCount = count($locales) - 1;
            $maxPossible = $total * $langCount;
            $pct = $maxPossible > 0 ? round($translated / $maxPossible * 100) : 0;
            $modelStats[] = [
                'label' => $stat['label'],
                'prefix' => $stat['prefix'],
                'total' => $total,
                'translated' => $translated,
                'missing' => $maxPossible - $translated,
                'pct' => $pct,
            ];
        }

        return view('admin.translations.index', compact(
            'allKeys', 'locales', 'locale', 'search', 'missingCount',
            'tab', 'logs', 'modelStats'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'locale' => 'required|string|in:en,ru,de,fr,it',
            'value' => 'nullable|string',
        ]);

        $this->languageService->updateKey(
            $request->key,
            $request->value ?? '',
            $request->locale
        );

        return redirect()->back()->with('success', 'Translation updated successfully.');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'translations' => 'required|array',
        ]);

        $this->languageService->bulkUpdate($request->translations);

        return redirect()->back()->with('success', 'Translations saved successfully.');
    }

    public function missing()
    {
        $locales = $this->languageService->getLocales();
        $missingByLocale = [];

        foreach ($locales as $loc) {
            if ($loc === 'en') continue;
            $missing = $this->languageService->getMissingKeys($loc);
            if (!empty($missing)) {
                $missingByLocale[$loc] = $missing;
            }
        }

        return view('admin.translations.missing', compact('missingByLocale', 'locales'));
    }

    public function scan()
    {
        $this->languageService->scanAll();
        return redirect()->route('admin.translations.missing')
            ->with('success', 'All translatable models scanned and synced into language files.');
    }

    public function fillMissing()
    {
        $count = $this->languageService->fillMissingFromEnglish();
        return redirect()->route('admin.translations.missing')
            ->with('success', "{$count} missing translations filled with English content as fallback.");
    }
}
