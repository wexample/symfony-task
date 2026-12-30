<?php

namespace Wexample\SymfonyTask\Tests\Fixtures\App;

use Wexample\SymfonyTask\WexampleSymfonyTaskBundle;
use Wexample\SymfonyTesting\Tests\Fixtures\AbstractFixtureKernel;

class AppKernel extends AbstractFixtureKernel
{
    protected function getFixtureDir(): string
    {
        return __DIR__;
    }

    protected function getExtraBundles(): iterable
    {
        return [
            new WexampleSymfonyTaskBundle(),
        ];
    }

    protected function getConfigFiles(): array
    {
        return [__DIR__.'/config/config.yaml'];
    }
}
