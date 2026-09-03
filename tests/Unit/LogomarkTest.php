<?php

it('keeps the inlined logomark path in step with the source svg', function (): void {
    $source = file_get_contents(__DIR__ . '/../../resources/svg/logomark.svg');
    $blade = file_get_contents(__DIR__ . '/../../resources/views/components/logomark.blade.php');

    preg_match('/<path d="([^"]+)"/', $source, $sourcePath);
    preg_match('/<path d="([^"]+)"/', $blade, $bladePath);

    expect($sourcePath[1])->not->toBeEmpty()
        ->and($bladePath[1])->toBe($sourcePath[1]);
});

it('ships the source svg with a currentColor fill and no hardcoded hex', function (): void {
    $source = file_get_contents(__DIR__ . '/../../resources/svg/logomark.svg');

    expect($source)
        ->toContain('fill="currentColor"')
        ->not->toMatch('/#[0-9a-fA-F]{3,6}/');
});
