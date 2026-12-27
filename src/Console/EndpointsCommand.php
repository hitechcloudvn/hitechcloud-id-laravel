<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Id\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud ID (OAuth 2.0 / OpenID Connect) endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/.well-known/openid-configuration', 'discovery->getOpenidConfiguration()', 'public'],
        ['GET', '/.well-known/jwks.json', 'discovery->getJwks()', 'public'],
        ['POST', '/token', 'token->exchangeAuthorizationCode()', 'public'],
        ['POST', '/token', 'token->refreshToken()', 'public'],
        ['POST', '/token', 'token->clientCredentialsToken()', 'public'],
        ['POST', '/token', 'token->deviceCodeToken()', 'public'],
        ['POST', '/introspect', 'token->introspectToken()', 'public'],
        ['POST', '/revoke', 'token->revokeToken()', 'public'],
        ['GET', '/userinfo', 'userinfo->getUserinfo()', 'public'],
        ['POST', '/register', 'registration->registerClient()', 'public'],
        ['POST', '/device_authorization', 'device->deviceAuthorization()', 'public'],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:id:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud ID (OAuth 2.0 / OpenID Connect) API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudId::client()->...');

        return self::SUCCESS;
    }
}
