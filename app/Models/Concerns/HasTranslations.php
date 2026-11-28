<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    public function t(string $field, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();
        $value = $this->getAttribute($field);

        if (is_array($value)) {
            $translated = $value[$locale] ?? null;
            if ($translated !== null && $translated !== '' && $translated !== []) {
                return $translated;
            }

            $fallback = $value['mr'] ?? ($value['en'] ?? null);
            if ($fallback !== null) {
                return $fallback;
            }

            return reset($value) ?: '';
        }

        return $value ?? '';
    }

    public function rawT(string $field, string $locale = 'mr'): mixed
    {
        $value = $this->getAttribute($field);

        if (is_array($value)) {
            return $value[$locale] ?? '';
        }

        return $locale === 'mr' ? ($value ?? '') : '';
    }
}

