<?php

namespace App\Observers;

use App\Models\Menu;
use App\Services\LanguageService;

class MenuObserver
{
    protected LanguageService $languageService;

    public function __construct(LanguageService $languageService)
    {
        $this->languageService = $languageService;
    }

    public function created(Menu $menu): void
    {
        $this->syncMenuItems($menu);
    }

    public function updated(Menu $menu): void
    {
        $this->syncMenuItems($menu);
    }

    public function deleted(Menu $menu): void
    {
        $this->languageService->removeModelKeys(Menu::class, $menu);
    }

    protected function syncMenuItems(Menu $menu): void
    {
        $items = $menu->items ?? [];
        foreach ($items as $index => $item) {
            $key = 'content.menu.' . $menu->id . '.item_' . $index . '.title';
            $this->languageService->updateKey($key, $item['title'] ?? '', 'en');
            foreach (['ru', 'de', 'fr', 'it'] as $locale) {
                if ($this->languageService->getKey($key, $locale) === null) {
                    $this->languageService->updateKey($key, '', $locale);
                }
            }

            if (!empty($item['children'])) {
                foreach ($item['children'] as $childIndex => $child) {
                    $childKey = 'content.menu.' . $menu->id . '.item_' . $index . '.child_' . $childIndex . '.title';
                    $this->languageService->updateKey($childKey, $child['title'] ?? '', 'en');
                    foreach (['ru', 'de', 'fr', 'it'] as $locale) {
                        if ($this->languageService->getKey($childKey, $locale) === null) {
                            $this->languageService->updateKey($childKey, '', $locale);
                        }
                    }
                }
            }
        }
    }
}
