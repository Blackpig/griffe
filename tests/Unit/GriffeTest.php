<?php

use BlackpigCreatif\Griffe\Griffe;

it('returns the default preset for a null label', function (): void {
    expect(Griffe::label(null))->toBe('by Blackpig Créatif');
});

it('returns the default preset for a blank label', function (): void {
    expect(Griffe::label('   '))->toBe('by Blackpig Créatif');
});

it('translates known presets', function (string $text, string $expected): void {
    expect(Griffe::label($text))->toBe($expected);
})->with([
    ['by', 'by Blackpig Créatif'],
    ['site', 'Site by Blackpig Créatif'],
    [' Site ', 'Site by Blackpig Créatif'],
]);

it('returns unknown text verbatim', function (): void {
    expect(Griffe::label('Crafted in Brittany'))->toBe('Crafted in Brittany');
});
