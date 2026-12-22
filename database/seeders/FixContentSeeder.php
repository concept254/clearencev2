<?php

namespace Database\Seeders;

use App\Models\Faq;
use Database\Seeders\Concerns\ReadsSeedData;
use Illuminate\Database\Seeder;

/**
 * Safe to run on an existing site:  php artisan db:seed --class=FixContentSeeder
 * Fills FAQ answers that were imported empty. It never overwrites an answer that already has text.
 */
class FixContentSeeder extends Seeder
{
    use ReadsSeedData;

    public function run(): void
    {
        $fixed = 0;
        foreach ($this->load('faqs') as $r) {
            $answer = $this->textToHtml($r['meta']['wpcf-answer'] ?? '');
            if ($answer === '') {
                continue;
            }
            $fixed += Faq::where('slug', $r['slug'])
                ->where(fn ($q) => $q->whereNull('answer')->orWhere('answer', ''))
                ->update(['answer' => $answer]);
        }
        $this->command?->info("FAQ answers restored: {$fixed}");
    }
}
