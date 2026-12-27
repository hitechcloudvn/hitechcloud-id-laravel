# HiTechCloud ID (OAuth 2.0 / OpenID Connect) cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud ID (OAuth 2.0 / OpenID Connect)](https://github.com/hitechcloudvn/hitechcloud-id-sdk) (`hitechcloud/id-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-id-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-id-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/id-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-id-config
```

Service provider và facade `HiTechCloudId` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_ID_URL` | Địa chỉ API (mặc định `https://iam.hitechcloud.vn/api/v1/sso/oauth2`) |
| `HITECHCLOUD_ID_TIMEOUT`, `HITECHCLOUD_ID_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Id\Facades\Id;

$result = Id::client()->discovery->getOpenidConfiguration();
```

Lỗi là lớp con của `HiTechCloud\Id\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:id:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:id:endpoints   # liệt kê 11 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
