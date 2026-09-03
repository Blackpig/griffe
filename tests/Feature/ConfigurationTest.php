<?php

use BlackpigCreatif\Griffe\GriffeServiceProvider;
use Illuminate\Support\ServiceProvider;

it('links to the configured url', function (): void {
    config()->set('griffe.url', 'https://example.test');

    expect(renderSignature())->toContain('href="https://example.test"');
});

it('defaults to opening in a new tab with a dofollow rel', function (): void {
    expect(renderSignature())
        ->toContain('target="_blank"')
        ->toContain('rel="noopener"')
        ->not->toContain('nofollow');
});

it('honours configured target and rel values', function (): void {
    config()->set('griffe.target', '_self');
    config()->set('griffe.rel', 'nofollow noopener');

    expect(renderSignature())
        ->toContain('target="_self"')
        ->toContain('rel="nofollow noopener"');
});

it('overrides the href per use', function (): void {
    config()->set('griffe.url', 'https://example.test');

    expect(renderSignature('href="https://override.test"'))
        ->toContain('href="https://override.test"')
        ->not->toContain('https://example.test');
});

it('overrides target and rel per use', function (): void {
    expect(renderSignature('target="_self" rel="nofollow noopener"'))
        ->toContain('target="_self"')
        ->toContain('rel="nofollow noopener"');
});

it('omits target and rel when they are configured empty', function (): void {
    config()->set('griffe.target', null);
    config()->set('griffe.rel', '');

    expect(renderSignature())
        ->not->toContain('target=')
        ->not->toContain('rel=');
});

it('reads the url from the environment', function (): void {
    expect(require __DIR__ . '/../../config/griffe.php')
        ->toHaveKey('url')
        ->and(file_get_contents(__DIR__ . '/../../config/griffe.php'))
        ->toContain("env('GRIFFE_URL'");
});

it('publishes the config under the griffe-config tag', function (): void {
    $paths = ServiceProvider::pathsToPublish(
        GriffeServiceProvider::class,
        'griffe-config'
    );

    expect($paths)->toHaveCount(1)
        ->and(array_values($paths)[0])->toEndWith('config/griffe.php');
});
