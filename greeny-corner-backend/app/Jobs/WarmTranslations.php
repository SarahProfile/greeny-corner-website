<?php

namespace App\Jobs;

use App\Services\TranslationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Translates plant-data strings in the background and stores them in the translation cache,
 * so list and detail requests can stay cached-only (see TranslationService::translatePlantDataCachedOnly).
 */
class WarmTranslations implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 900;
    public int $tries = 2;

    /** @param string[] $texts */
    public function __construct(public array $texts, public string $targetLang = 'ar')
    {
    }

    public function handle(TranslationService $translator): void
    {
        foreach ($this->texts as $text) {
            // translate() caches a success for 30 days and skips anything already cached
            $translator->translate($text, $this->targetLang, 'en');
        }
    }
}
