<?php

namespace BlackpigCreatif\Griffe\Tests;

use BlackpigCreatif\Griffe\GriffeServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            GriffeServiceProvider::class,
        ];
    }
}
