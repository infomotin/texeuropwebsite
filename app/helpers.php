<?php

if (!function_exists('__t')) {
    function __t(?string $key, string $fallback = ''): string
    {
        if ($key === null) {
            return $fallback;
        }
        $translated = __($key);
        return ($translated !== '' && $translated !== $key) ? $translated : $fallback;
    }
}
