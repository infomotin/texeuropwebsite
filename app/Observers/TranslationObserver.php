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
        $this->saveRequestTranslations($model);
    }

    public function updated($model): void
    {
        $this->languageService->syncModel(get_class($model), $model);
        $this->saveRequestTranslations($model);
    }

    protected function saveRequestTranslations($model): void
    {
        if (request()->has('translations')) {
            $translations = request()->input('translations');
            $prefix = $this->languageService->getModelPrefix(get_class($model));
            foreach ($translations as $locale => $fields) {
                if (is_array($fields)) {
                    foreach ($fields as $field => $value) {
                        $key = "{$prefix}.{$model->id}.{$field}";
                        $this->languageService->updateKey($key, $value ?? '', $locale, 'model_form');
                    }
                }
            }
        }
    }

    public function deleted($model): void
    {
        $this->languageService->removeModelKeys(get_class($model), $model);
    }
}
