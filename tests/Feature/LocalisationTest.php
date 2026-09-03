<?php

it('renders the english presets when the app locale is english', function (): void {
    app()->setLocale('en');

    expect(renderSignature())->toContain('by Blackpig Créatif')
        ->and(renderSignature('text="site"'))->toContain('Site by Blackpig Créatif');
});

it('renders the french presets when the app locale is french', function (): void {
    app()->setLocale('fr');

    expect(renderSignature())->toContain('par Blackpig Créatif')
        ->and(renderSignature('text="site"'))->toContain('Site par Blackpig Créatif');
});

it('falls back to the configured locale for an untranslated app locale', function (): void {
    app()->setLocale('de');
    config()->set('griffe.locale_fallback', 'fr');

    expect(renderSignature())->toContain('par Blackpig Créatif');
});

it('honours a changed fallback locale', function (): void {
    app()->setLocale('de');
    config()->set('griffe.locale_fallback', 'en');

    expect(renderSignature())->toContain('by Blackpig Créatif');
});

it('never leaks a raw translation key', function (): void {
    app()->setLocale('de');

    expect(renderSignature())->not->toContain('griffe::messages');
});
