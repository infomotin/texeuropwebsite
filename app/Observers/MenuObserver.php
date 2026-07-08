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
            $title = $item['title'] ?? '';
            $key = 'content.menu.' . $menu->id . '.item_' . $index . '.title';
            $this->languageService->updateKey($key, $title, 'en');
            foreach (['ru', 'de', 'fr', 'it'] as $locale) {
                $existing = $this->languageService->getKey($key, $locale);
                if ($existing === null || $existing === '') {
                    $this->languageService->updateKey($key, $title, $locale);
                }
            }

            if (!empty($item['children'])) {
                foreach ($item['children'] as $childIndex => $child) {
                    $childTitle = $child['title'] ?? '';
                    $childKey = 'content.menu.' . $menu->id . '.item_' . $index . '.child_' . $childIndex . '.title';
                    $this->languageService->updateKey($childKey, $childTitle, 'en');
                    foreach (['ru', 'de', 'fr', 'it'] as $locale) {
                        $existing = $this->languageService->getKey($childKey, $locale);
                        if ($existing === null || $existing === '') {
                            $this->languageService->updateKey($childKey, $childTitle, $locale);
                        }
                    }
                }
            }
        }
    }
}
