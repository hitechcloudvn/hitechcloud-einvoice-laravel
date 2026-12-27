<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Einvoice\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Einvoice\Facades\Einvoice;
use HiTechCloud\Laravel\Einvoice\EinvoiceServiceProvider;
use HiTechCloud\Einvoice\HttpSender;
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
        $this->app->forgetInstance(\HiTechCloud\Einvoice\EinvoiceClient::class);
        Einvoice::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, EinvoiceServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudEinvoice' => Einvoice::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-einvoice.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-einvoice.key', 'test_key');
        $app['config']->set('hitechcloud-einvoice.secret', 'test_secret');
    }
}
