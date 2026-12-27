<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Id\Console;

use Illuminate\Console\Command;
use HiTechCloud\Id\IdClient;
use HiTechCloud\Id\Exception\ApiError;

/** Checks connectivity and credentials by calling getOpenidConfiguration (GET /.well-known/openid-configuration). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:id:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud ID (OAuth 2.0 / OpenID Connect)';

    public function handle(IdClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->discovery->getOpenidConfiguration();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /.well-known/openid-configuration');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
