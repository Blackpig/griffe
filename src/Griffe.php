<?php

namespace BlackpigCreatif\Griffe;

use BlackpigCreatif\Griffe\Enums\Preset;
use Illuminate\Support\Facades\Lang;

final class Griffe
{
    /**
     * Resolve the signature label.
     *
     * A blank value falls back to the default preset, a recognised preset name
     * is translated, and anything else is treated as freetext and returned
     * verbatim.
     */
    public static function label(?string $text = null): string
    {
        if (blank($text)) {
            return self::translate(Preset::BY);
        }

        $preset = Preset::tryFrom(mb_strtolower(trim($text)));

        if (! $preset instanceof Preset) {
            return $text;
        }

        return self::translate($preset);
    }

    private static function translate(Preset $preset): string
    {
        $line = "griffe::messages.{$preset->value}";

        // Checked without Laravel's own fallback so that app.fallback_locale
        // cannot pre-empt the package's configured locale_fallback.
        if (Lang::has($line, fallback: false)) {
            return Lang::get($line);
        }

        return Lang::get($line, [], config('griffe.locale_fallback', 'fr'));
    }
}
