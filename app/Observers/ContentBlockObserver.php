<?php

namespace App\Observers;

use App\Models\ContentBlock;
use App\Services\LanguageService;

class ContentBlockObserver
{
    protected LanguageService $languageService;

    public function __construct(LanguageService $languageService)
    {
        $this->languageService = $languageService;
    }

    public function created(ContentBlock $contentBlock): void
    {
        $this->languageService->syncModel(ContentBlock::class, $contentBlock);
    }

    public function updated(ContentBlock $contentBlock): void
    {
        $this->languageService->syncModel(ContentBlock::class, $contentBlock);
    }

    public function deleted(ContentBlock $contentBlock): void
    {
        $this->languageService->removeModelKeys(ContentBlock::class, $contentBlock);
    }
}
