# Griffe

A couturier's *griffe* is the signature label sewn into the work. This package is the digital equivalent. One tiny Blade component that signs a Laravel site with a Blackpig Créatif attribution link.

No Livewire, no Alpine, no build step. Static markup, one dependency, and a colour that inherits from whatever footer you drop it into.

## Requirements

- PHP 8.4
- Laravel 12 or 13

## Installation

```bash
composer require blackpig-creatif/griffe
```

That is the whole install. The service provider is auto-discovered and the component is ready to use.

Publishing the config is optional:

```bash
php artisan vendor:publish --tag=griffe-config
```

## Usage

```blade
<x-griffe::signature />
```

Renders "by Blackpig Créatif" (or "par Blackpig Créatif" when the app locale is French).

### Presets

```blade
<x-griffe::signature text="site" />
```

Renders "Site by Blackpig Créatif" / "Site par Blackpig Créatif".

### Freetext

Anything that is not a recognised preset is used verbatim, no translation applied:

```blade
<x-griffe::signature text="Site design and concept by Blackpig Créatif" />
```

### Logomark

```blade
<x-griffe::signature icon />
```

Renders the logomark alone. The label is still emitted, visually hidden with `sr-only`, so screen readers announce the attribution.

Add `text` to bring the label back into view alongside the mark:

```blade
<x-griffe::signature icon text="by" />
<x-griffe::signature icon text="site" />
```

### In a footer

```blade
<footer class="bg-forest text-white/70 text-sm">
    <div class="mx-auto max-w-6xl px-6 py-8 flex justify-between">
        <p>&copy; {{ now()->year }} Chic et Unique</p>
        <x-griffe::signature icon text="by" class="opacity-70 hover:opacity-100" />
    </div>
</footer>
```

The link uses `text-current` and the logomark uses `fill="currentColor"`, so both take the colour of the surrounding text. There is no `theme` prop and none is needed.

## Props

| Prop | Type | Default | Notes |
|---|---|---|---|
| `icon` | bool | `false` | Inline SVG logomark, filled with `currentColor` |
| `text` | string, null | `null` | `null` for the default label, `"by"` or `"site"` for a preset, anything else used verbatim |
| `href` | string, null | config `url` | Per-use override |
| `target` | string, null | config `target` | Omitted from the markup when empty |
| `rel` | string, null | config `rel` | Omitted from the markup when empty |
| `class` | string | `''` | Appended to the base classes on the outer `<a>` |
| `iconSize` | string | `1.5em` | Sized in `em` so the mark always tracks the surrounding font size |

Any other attribute (`id`, `data-*`, `aria-label`) passes straight through to the `<a>`.

## Output

A single inline `<a>`, no wrapper element, so it drops straight into whatever markup you already have.

```html
<a href="https://blackpigcreatif.agency" target="_blank" rel="noopener" class="inline-flex items-center gap-1 hover:underline text-current">
    <svg fill="currentColor" aria-hidden="true" ...>...</svg>
    <span>by Blackpig Créatif</span>
</a>
```

The base classes are Tailwind utilities. If a project does not use Tailwind they are inert and the link still renders correctly, just without the flex alignment.

## Configuration

```php
return [
    'url' => env('GRIFFE_URL', 'https://blackpigcreatif.agency'),
    'target' => '_blank',
    'rel' => 'noopener',
    'locale_fallback' => 'fr',
];
```

`blackpigcreatif.agency` is not live yet. Point a site elsewhere without publishing the config:

```dotenv
GRIFFE_URL=https://blackpig.eu
```

### The rel default

`rel` defaults to `noopener` only, deliberately. These are our own client sites, so the credit is a legitimate dofollow backlink. Any client who would rather it did not pass link equity gets an override:

```blade
<x-griffe::signature rel="nofollow noopener" />
```

Or set it globally in the published config.

## Localisation

English and French ship with the package and resolve off `app()->getLocale()`. A French client site with `app.locale` set to `fr` gets "Site par Blackpig Créatif" with zero configuration.

When the app locale has no Griffe translations, `locale_fallback` decides what is rendered. This is checked independently of Laravel's own `app.fallback_locale`, so a site running in English with French as the Griffe fallback behaves as configured.

To add a locale or reword the presets:

```bash
php artisan vendor:publish --tag=griffe-translations
```

Then edit `lang/vendor/griffe/{locale}/messages.php`.

## Overriding the markup

```bash
php artisan vendor:publish --tag=griffe-views
```

Both components land in `resources/views/vendor/griffe/components/`.

## The logomark

The source asset lives at `resources/svg/logomark.svg`. It is inlined into `resources/views/components/logomark.blade.php` so rendering costs no file I/O. A test asserts the two stay in step, so if you edit the SVG, copy the new path data into the Blade file or the suite will tell you.

It is an intricate mark. `iconSize` defaults to `1.5em` rather than `1em` to give the internal detail a fighting chance at footer scale. Below roughly 16px the fine lines start to fill in.

## Testing

```bash
composer test
```

## Licence

MIT. See [LICENSE.md](LICENSE.md).
