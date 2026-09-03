# Griffe — BPC Footer Signature Component

Spec for CC. Small standalone Laravel package, dropped into client Filament/Laravel sites, renders a Blackpig Créatif attribution link in a footer.

## Package

- Packagist: `blackpig-creatif/griffe`
- Namespace: `BlackpigCreatif\Griffe\`
- Component namespace: `griffe` → `<x-griffe::signature />`
- Laravel `^12.0|^13.0`, PHP 8.4
- Dependency: `illuminate/support` only. No Livewire, no Alpine — this is static markup, keep it a zero-JS-footprint package so it's cheap to pull into any client site.
- Pest v4 tests, standard BPC package skeleton/CI

Note: this is a distributable package with its own component namespace (like `x-filament::`), separate from your per-site `layout`/`furniture`/`type`/`frame` component conventions — those are site-local, this ships externally.

## Component API

```blade
<x-griffe::signature />
<!-- "by Blackpig Créatif" (or "par Blackpig Créatif" if app locale is fr) -->

<x-griffe::signature text="site" />
<!-- preset -> "Site by Blackpig Créatif" -->

<x-griffe::signature text="Site design and concept by Blackpig Créatif" />
<!-- anything else -> used verbatim -->

<x-griffe::signature icon />
<!-- logomark only, sr-only text for a11y -->

<x-griffe::signature icon text="by" />
<!-- logomark + short text -->
```

Props:

| Prop | Type | Default | Notes |
|---|---|---|---|
| `icon` | bool | `false` | inline SVG logomark, `fill="currentColor"` |
| `text` | string\|null | `null` | `null` = default label, `"site"` = preset, anything else = freetext verbatim |
| `href` | string\|null | config `url` | per-use override |
| `target` | string | config `target` | |
| `rel` | string | config `rel` | see backlink note below |
| `class` | string | `''` | passed to outer `<a>` |
| `iconSize` | string | `1em` | sized in `em` so it always matches surrounding font-size |

## Config (`config/griffe.php`, publishable as `griffe-config`)

```php
return [
    'url' => env('GRIFFE_URL', 'https://blackpigcreatif.agency'),
    'target' => '_blank',
    'rel' => 'noopener',
    'locale_fallback' => 'fr',
];
```

`blackpigcreatif.agency` isn't live yet, so this is a placeholder — trivially overridden per-site via `.env` until it exists, or point it at `blackpig.eu` in the meantime. Worth deciding now rather than later (see open questions).

## Rendering

Single inline `<a>`, no wrapper `<div>` — drops straight into `<div><x-griffe::signature /></div>` as written:

```html
<a href="..." target="_blank" rel="noopener" class="inline-flex items-center gap-1 hover:underline text-current">
  <svg fill="currentColor" ...>...</svg> <!-- only if icon -->
  <span>by Blackpig Créatif</span>
</a>
```

- Colour inherits from surrounding text (`text-current` / `currentColor`) rather than a `theme="light|dark"` prop — one component works on any client footer regardless of its colour scheme.
- `icon`-only usage still needs a `sr-only` span or `aria-label` — a bare logomark isn't enough for screen readers.

## i18n

Ship `lang/fr/messages.php` and `lang/en/messages.php` for the two presets, resolved off `app()->getLocale()` with `locale_fallback` as backup. French client site with `app.locale = fr` gets "Site par Blackpig Créatif" with zero config.

## Backlink / SEO note

Defaulting `rel` to `noopener` only, not `nofollow` — deliberate call: these are your own client sites, so the credit link is a legitimate dofollow backlink to your own agency site. Flagging it so it's a conscious decision rather than a copy-pasted default; easy to override per-client if one ever objects (`rel="nofollow noopener"`).

## Logo asset

Needs a vector logomark simplified enough to read at footer scale (~16–20px). Do you already have an SVG version anywhere (Sceau's OG image generation, brand assets for blackpigcreatif.agency), or does CC need to trace/recreate one from a raster logo? Worth settling before build — inline SVG only works if the mark survives being tiny.

## Testing (Pest v4)

- text-only default render
- icon variant render + sr-only text present
- `text="site"` preset vs freetext vs default
- config override via published config and `.env`
- locale switch fr/en
- `href`/`target`/`rel` overrides

## Build order for CC

1. Package skeleton — composer.json, service provider (`loadViewsFrom(..., 'griffe')`, config registration/publish tag)
2. Single anonymous Blade component with `@props`
3. Lang files (fr/en)
4. Pest tests
5. README with `composer require blackpig-creatif/griffe` + usage examples

## Open questions

1. **Name** — "Griffe" is my pick (a couturier's *griffe* is their signature label sewn into the work — fits the "digital artisan" framing). Alternatives: *Poinçon* (goldsmith's hallmark), *Empreinte* (imprint), *Estampille* (stamp). Check nothing already uses one of these.
2. Got a vector logomark already, or does this need creating from scratch?
3. Default `href` — `blackpigcreatif.agency` (even pre-launch), `blackpig.eu`, or no href/text-only until there's somewhere to send people?
4. Happy with dofollow-by-default, or would you rather it default to `nofollow`?
