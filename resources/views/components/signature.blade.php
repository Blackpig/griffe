@props([
    'icon' => false,
    'text' => null,
    'href' => null,
    'target' => null,
    'rel' => null,
    'class' => '',
    'iconSize' => '1.5em',
])

@php
    $label = \BlackpigCreatif\Griffe\Griffe::label($text);

    // With the logomark showing and no explicit text, the label is still
    // rendered but visually hidden so screen readers get the attribution.
    $labelIsVisible = ! $icon || filled($text);

    $link = [
        'href' => $href ?? config('griffe.url'),
        'class' => trim('inline-flex items-center gap-1 hover:underline text-current ' . $class),
    ];

    $resolvedTarget = $target ?? config('griffe.target');
    $resolvedRel = $rel ?? config('griffe.rel');

    if (filled($resolvedTarget)) {
        $link['target'] = $resolvedTarget;
    }

    if (filled($resolvedRel)) {
        $link['rel'] = $resolvedRel;
    }
@endphp

<a {{ $attributes->merge($link) }}>@if ($icon)<x-griffe::logomark :size="$iconSize" />@endif<span{!! $labelIsVisible ? '' : ' class="sr-only"' !!}>{{ $label }}</span></a>
