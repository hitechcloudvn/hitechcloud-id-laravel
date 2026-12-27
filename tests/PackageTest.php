<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Id\Tests;

use HiTechCloud\Laravel\Id\Console\EndpointsCommand;
use HiTechCloud\Laravel\Id\Facades\Id;
use HiTechCloud\Id\IdClient;
use HiTechCloud\Id\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(IdClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-id'));
        self::assertSame($client, Id::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Id::client()->discovery->getOpenidConfiguration();
        self::assertSame('/v1/.well-known/openid-configuration', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertArrayNotHasKey('Authorization', $this->sender->calls[0]['headers']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Id::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(11, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:id:endpoints')
            ->expectsOutputToContain('/.well-known/openid-configuration')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:id:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:id:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/id-laravel')->assertExitCode(0);
    }
}
