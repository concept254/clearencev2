<?php

namespace Database\Seeders\Concerns;

trait ReadsSeedData
{
    protected function load(string $name): array
    {
        return json_decode(file_get_contents(database_path("seeders/data/{$name}.json")), true) ?: [];
    }

    /** The WordPress export contains literal "\n" sequences; strip them and tidy whitespace. */
    protected function clean(?string $html): string
    {
        return trim(str_replace('\n', '', (string) $html));
    }

    /** Plain text from the old Toolset fields becomes tidy HTML paragraphs (existing HTML is kept as is). */
    protected function textToHtml(?string $text): string
    {
        $text = trim(str_replace('\n', "\n", (string) $text));
        if ($text === '') {
            return '';
        }
        if ($text !== strip_tags($text)) {
            return $text;
        }

        return collect(preg_split('/\n+/', $text))->map(fn ($line) => '<p>' . e(trim($line)) . '</p>')->implode('');
    }

    protected function seo(array $row): array
    {
        return [
            'seo_title' => $row['seo']['title'] ?: null,
            'seo_description' => $row['seo']['description'] ?: null,
            'seo_focus_keyword' => $row['seo']['focus_keyword'] ?: null,
            'seo_noindex' => (bool) ($row['seo']['noindex'] ?? false),
        ];
    }

    protected function status(array $row): string
    {
        return $row['status'] === 'publish' ? 'published' : 'draft';
    }
}
