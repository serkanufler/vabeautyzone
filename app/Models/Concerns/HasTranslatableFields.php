<?php

namespace App\Models\Concerns;

trait HasTranslatableFields
{
    /**
     * Belirtilen alanın, o an aktif olan dildeki (app()->getLocale())
     * metnini döndürür. O dilde veri girilmemişse Türkçe'ye, o da
     * yoksa ilk dolu değere düşer. Hiçbiri yoksa boş string döner.
     */
    public function trans(string $field): string
    {
        $value = $this->{$field};

        if (is_array($value)) {
            $locale = app()->getLocale();

            if (! empty($value[$locale])) {
                return $value[$locale];
            }

            if (! empty($value['tr'])) {
                return $value['tr'];
            }

            foreach ($value as $v) {
                if (! empty($v)) {
                    return $v;
                }
            }

            return '';
        }

        return (string) ($value ?? '');
    }
}
