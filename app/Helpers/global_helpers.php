<?php


if (!function_exists('___')) {
    function ___($key)
    {
        $locale = App::getLocale();
        $langPath = resource_path("lang/{$locale}.json");

        // if file doesn't exist, create it
        if (!file_exists($langPath)) {
            file_put_contents($langPath, json_encode(new stdClass(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        // read file
        $translations = json_decode(file_get_contents($langPath), true) ?: [];

        // add key if not exists
        if (!array_key_exists($key, $translations)) {
            $translations[$key] = "";
            file_put_contents($langPath, json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        // return the translation (Laravel’s normal behavior)
        return __($key);
    }
}