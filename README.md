<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud ID for Laravel: OAuth 2.0 and OpenID Connect calls to HiTechCloud ID from Laravel"></p>

# HiTechCloud ID for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud ID. It registers the PHP client `hitechcloud/id-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12; the API itself needs no key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-id-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-id-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the package adds to Laravel: Authorization code; Service accounts; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-id-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-id-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/id-laravel)](https://packagist.org/packages/hitechcloud/id-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/id-sdk`](https://github.com/hitechcloudvn/hitechcloud-id-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/id-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/id-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-id-config
```

The service provider and the `HiTechCloudId` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_ID_URL` | API base URL (default `https://iam.hitechcloud.vn/api/v1/sso/oauth2`) |
| `HITECHCLOUD_ID_TIMEOUT`, `HITECHCLOUD_ID_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-id.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Id\IdClient;
use HiTechCloud\Laravel\Id\Facades\Id;

$result = Id::client()->discovery->getOpenidConfiguration();

// or inject the client
public function show(IdClient $client) { return $client->discovery->getOpenidConfiguration(); }
```

Errors are `HiTechCloud\Id\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `discovery` | 2 | OIDC discovery document; JSON Web Key Set to verify id_token/JWT |
| `token` | 6 | Exchange authorization code; Refresh tokens; Machine token for a service account; Poll device flow |
| `userinfo` | 1 | OIDC UserInfo for the access token |
| `registration` | 1 | RFC 7591 dynamic registration of a PUBLIC client |
| `device` | 1 | RFC 8628 start device/CLI login |

Each group is a property of the client, for example `Id::client()->discovery`. `php artisan hitechcloud:id:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-id-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:id:ping        # check configuration and connectivity
php artisan hitechcloud:id:endpoints   # list the 11 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Id\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
