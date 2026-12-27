<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Einvoice\Tests;

use HiTechCloud\Laravel\Einvoice\Console\EndpointsCommand;
use HiTechCloud\Laravel\Einvoice\Facades\Einvoice;
use HiTechCloud\Einvoice\EinvoiceClient;
use HiTechCloud\Einvoice\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(EinvoiceClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-einvoice'));
        self::assertSame($client, Einvoice::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Einvoice::client()->account->ping();
        self::assertSame('/v1/ping', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('test_key', $this->sender->calls[0]['headers']['X-Api-Key']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Einvoice::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(6, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:einvoice:endpoints')
            ->expectsOutputToContain('/ping')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:einvoice:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:einvoice:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/einvoice-laravel')->assertExitCode(0);
    }
}
