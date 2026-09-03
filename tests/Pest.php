<?php

use BlackpigCreatif\Griffe\Tests\TestCase;
use Illuminate\Support\Facades\Blade;

uses(TestCase::class)->in(__DIR__);

function renderSignature(string $attributes = ''): string
{
    return Blade::render("<x-griffe::signature {$attributes} />");
}
