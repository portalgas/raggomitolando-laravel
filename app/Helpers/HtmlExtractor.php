<?php

namespace App\Helpers;

class HtmlExtractor
{
    public static function imageAndContent(string $html, int $limit = 250): array
    {
        $imageSrc = null;

        if (trim($html) !== '') {
            $dom = new \DOMDocument();
            $previous = libxml_use_internal_errors(true);

            // Wrapper UTF-8 per evitare corruzione di accenti e caratteri speciali
            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

            libxml_clear_errors();
            libxml_use_internal_errors($previous);

            $images = $dom->getElementsByTagName('img');
            if ($images->length > 0) {
                $src = trim((string) $images->item(0)?->getAttribute('src'));
                if ($src !== '') {
                    $imageSrc = $src;
                }
            }
        }

        // Rimuove tag, decodifica entità e normalizza gli spazi
        $plainText = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plainText = preg_replace('/\s+/u', ' ', trim($plainText)) ?? '';

        $content = mb_strlen($plainText, 'UTF-8') > $limit
            ? rtrim(mb_substr($plainText, 0, $limit, 'UTF-8')) . '…'
            : $plainText;

        return [
            'image' => $imageSrc,
            'content' => $content,
        ];
    }
}