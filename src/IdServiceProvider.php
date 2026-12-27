<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Id;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Id\IdClient;
use HiTechCloud\Id\HttpSender;

/** Registers the HiTechCloud ID (OAuth 2.0 / OpenID Connect) client, facade alias, commands. */
final class IdServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-id';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-id.php';
    }

    protected function clientClass(): string
    {
        return IdClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/id-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new IdClient($options);
    }
}
