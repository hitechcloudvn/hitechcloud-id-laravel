<p align="center"><img src="images/banner-en.png" alt="HiTechCloud ID for Laravel"></p>

# HiTechCloud ID for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

OAuth 2.0 and OpenID Connect calls to HiTechCloud ID from Laravel.

Download: [PowerPoint](hitechcloud-id-laravel-en.pptx) · [PDF](hitechcloud-id-laravel-en.pdf)

## Less wiring, same client

| Before | With this project |
| --- | --- |
| Token refresh code sits inside a controller | The injected client exchanges, refreshes and revokes tokens |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |
| Nobody knows if the settings on the new server are right | hitechcloud:id:ping checks configuration and connection |

## What the package adds to Laravel

<img src="images/features-en.png" alt="Authorization code; Service accounts; Client from the container; One config file; Typed exceptions; Artisan commands">

## From Composer to the first call

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## Packages and files involved

| Part | What it does |
| --- | --- |
| hitechcloud/id-laravel | This package: provider, facade, config file and commands |
| hitechcloud/id-sdk | PHP client with 11 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-id.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Install and check

1. Require the package with Composer and publish the config file
2. Run the ping command
3. Inject the client where you need it

```bash
composer require hitechcloud/id-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-id-config

# .env needs nothing: the API is public

php artisan hitechcloud:id:ping
php artisan hitechcloud:id:endpoints
```

## Keep in mind

- **No authorize helper.** The browser redirect is not part of the SDK: build the link and the PKCE pair yourself
- **No HTTP Basic.** Client ID and secret are sent in the form body; public clients use PKCE without a secret
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-id-laravel-en.pdf)
