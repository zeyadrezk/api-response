<?php

namespace Zeyadrezk\ApiResponse\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use Zeyadrezk\ApiResponse\ApiResponseServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            ApiResponseServiceProvider::class,
        ];
    }
}
