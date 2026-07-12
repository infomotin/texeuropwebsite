<?php

namespace App\Observers;

use App\Services\LanguageService;

class TranslationObserver
{
    protected LanguageService $languageService;

    public function __construct(LanguageService $languageService)
    {
        $this->languageService = $languageService;
    }

    public function created($model): void
    {
        $this->languageService->syncModel(get_class($model), $model);
    }

    public function updated($model): void
    {
        $this->languageService->syncModel(get_class($model), $model);
    }

    public function deleted($model): void
    {
        $this->languageService->removeModelKeys(get_class($model), $model);
    }
}
