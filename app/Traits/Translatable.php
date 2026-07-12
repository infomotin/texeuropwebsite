<?php

namespace App\Traits;

trait Translatable
{
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (property_exists($this, 'translatable') && in_array($key, $this->translatable) && !request()->is('admin*')) {
            $prefix = $this->getModelPrefix();
            $transKey = "{$prefix}.{$this->id}.{$key}";
            $translated = __($transKey);
            
            if ($translated !== $transKey && $translated !== '') {
                return $translated;
            }
        }

        return $value;
    }

    protected function getModelPrefix(): string
    {
        $map = [
            'App\Models\Post' => 'content.post',
            'App\Models\Page' => 'content.page',
            'App\Models\Menu' => 'content.menu',
            'App\Models\Product' => 'content.product',
            'App\Models\ProductCategory' => 'content.product_category',
            'App\Models\JobCircular' => 'content.job_circular',
            'App\Models\Notice' => 'content.notice',
            'App\Models\Slider' => 'content.slider',
            'App\Models\ContentBlock' => 'content.content_block',
        ];

        $class = get_class($this);
        return $map[$class] ?? 'content.' . class_basename($class);
    }
}
