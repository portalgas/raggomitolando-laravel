<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'content',
        'meta_title',
        'meta_description',
        'is_published',
        'body',
        'gjs_css',
        'gjs_data',    
        'json_content'
    ];

    protected $casts = [
        'title' => 'array',
        'content' => 'array',
        'is_published' => 'boolean',
        'gjs_data' => 'array',
        'json_content' => 'json',
    ];

    /**
     * Recupera il valore tradotto nella lingua corrente con fallback automatico.
     */
    public function translate(string $field, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $values = $this->{$field} ?? [];

        if (! is_array($values)) {
            return (string) $values;
        }

        return $values[$locale]
            ?? $values[config('app.fallback_locale')]
            ?? (reset($values) ?: '');
    }

    public function translateAttribute(string $attribute, ?string $locale = null): ?string
    {
        $raw = $this->getAttribute($attribute);

        if (is_null($raw) || $raw === '') {
            return null;
        }

        if (is_array($raw)) {
            $data = $raw;
        } elseif (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $data = $decoded;
            } else {
                return $raw; // testo semplice non JSON
            }
        } else {
            return (string) $raw;
        }

        $targetLocale = $locale ?? app()->getLocale();

        foreach ([$targetLocale, 'it', 'en'] as $lang) {
            if (!empty($data[$lang]) && is_string($data[$lang])) {
                return $data[$lang];
            }
        }

        foreach ($data as $value) {
            if (!empty($value) && is_string($value)) {
                return $value;
            }
        }

        return null;
    }    
}