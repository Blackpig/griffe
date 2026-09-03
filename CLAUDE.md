# Griffe

A single Blade component that renders a Blackpig Créatif attribution link in a client site footer.

## Package-Specific Notes

- **Keep it tiny.** The only runtime dependency is `illuminate/support`. No Livewire, no Alpine, no spatie/laravel-package-tools, no build step. The point of the package is that it is cheap to pull into any client site, so a new dependency needs a very good reason.
- **Plain `ServiceProvider`**, not `PackageServiceProvider`. Deliberate, for the reason above. It is about thirty lines.
- **No wrapper element.** The component renders a single `<a>` so it drops into existing markup unchanged. Do not add a containing `div`.
- **Colour is inherited**, never set. `text-current` on the link and `fill="currentColor"` on the mark. One component works on any client footer regardless of colour scheme, which is why there is no `theme` prop.
- **Preset resolution** lives in `BlackpigCreatif\Griffe\Griffe::label()`, not in the Blade file. Presets are the `Preset` enum cases (`by`, `site`), matched case-insensitively. Anything else is freetext and returned verbatim.
- **Locale fallback** uses `Lang::has($line, fallback: false)`. Without disabling the translator's own fallback, `app.fallback_locale` pre-empts the package's `locale_fallback` config and it silently never fires.
- **`rel` defaults to `noopener` only**, not `nofollow`. Conscious SEO decision, documented in the README and the config file. Do not "fix" it.
- **The logomark is duplicated** between `resources/svg/logomark.svg` (source) and `resources/views/components/logomark.blade.php` (inlined, so rendering costs no file I/O). `tests/Unit/LogomarkTest.php` asserts they match. Edit the SVG, then copy the path data across.

## DRY / Traits

Nothing here warrants a trait. There is one public entry point (`Griffe::label()`) and one component. If a second BPC package ever needs the same "preset name, else verbatim" label resolution, extract it then, not now.
