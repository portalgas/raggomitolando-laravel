<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'is_published',
        'body',
        'gjs_css',
        'gjs_data',    
        'json_source',
        'type'    
    ];

    protected $casts = [
        'title' => 'array',
        'content' => 'array',
        'is_published' => 'boolean',
        'gjs_data' => 'array',
        'json_source' => 'json',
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
}