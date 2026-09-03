<?php

it('renders a text only signature by default', function (): void {
    $html = renderSignature();

    expect($html)
        ->toContain('by Blackpig Créatif')
        ->not->toContain('<svg')
        ->not->toContain('sr-only');
});

it('renders a single anchor with no wrapper element', function (): void {
    $html = trim(renderSignature());

    expect($html)
        ->toStartWith('<a ')
        ->toEndWith('</a>');
});

it('inherits colour from the surrounding text', function (): void {
    expect(renderSignature())->toContain('text-current');
});

it('renders the logomark and hides the label from sight when icon is set', function (): void {
    $html = renderSignature('icon');

    expect($html)
        ->toContain('<svg')
        ->toContain('fill="currentColor"')
        ->toContain('sr-only')
        ->toContain('by Blackpig Créatif');
});

it('marks the logomark as decorative so the label is the only announced text', function (): void {
    expect(renderSignature('icon'))->toContain('aria-hidden="true"');
});

it('shows the label alongside the logomark when text is given', function (): void {
    $html = renderSignature('icon text="by"');

    expect($html)
        ->toContain('<svg')
        ->toContain('by Blackpig Créatif')
        ->not->toContain('sr-only');
});

it('resolves the site preset', function (): void {
    expect(renderSignature('text="site"'))->toContain('Site by Blackpig Créatif');
});

it('resolves presets regardless of casing', function (): void {
    expect(renderSignature('text="SITE"'))->toContain('Site by Blackpig Créatif');
});

it('uses any other text verbatim', function (): void {
    $html = renderSignature('text="Site design and concept by Blackpig Créatif"');

    expect($html)->toContain('Site design and concept by Blackpig Créatif');
});

it('sizes the logomark in em so it tracks the surrounding font size', function (): void {
    expect(renderSignature('icon'))->toContain('height: 1.5em');
});

it('accepts an icon size override', function (): void {
    expect(renderSignature('icon icon-size="2em"'))->toContain('height: 2em');
});

it('appends the class prop to the base classes', function (): void {
    $html = renderSignature('class="text-sm opacity-70"');

    expect($html)
        ->toContain('inline-flex')
        ->toContain('text-sm opacity-70');
});

it('passes arbitrary attributes through to the anchor', function (): void {
    expect(renderSignature('id="footer-credit" data-testid="griffe"'))
        ->toContain('id="footer-credit"')
        ->toContain('data-testid="griffe"');
});
