<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Id\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Id\IdClient.
 *
 * @property-read \HiTechCloud\Id\Resources\DiscoveryResource $discovery
 * @property-read \HiTechCloud\Id\Resources\TokenResource $token
 * @property-read \HiTechCloud\Id\Resources\UserinfoResource $userinfo
 * @property-read \HiTechCloud\Id\Resources\RegistrationResource $registration
 * @property-read \HiTechCloud\Id\Resources\DeviceResource $device
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Id\IdClient
 */
final class Id extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-id';
    }

    /** The underlying client, for resource access: Id::client()->discovery->... */
    public static function client(): \HiTechCloud\Id\IdClient
    {
        /** @var \HiTechCloud\Id\IdClient */
        return static::getFacadeRoot();
    }
}
