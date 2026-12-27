<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Id\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Id\Facades\Id;
use HiTechCloud\Laravel\Id\IdServiceProvider;
use HiTechCloud\Id\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Id\IdClient::class);
        Id::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, IdServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudId' => Id::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-id.base_url', 'https://api.example.test/v1');
    }
}
