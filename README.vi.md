<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud ID cho Laravel: Gọi OAuth 2.0 và OpenID Connect của HiTechCloud ID từ Laravel"></p>

# HiTechCloud ID cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud ID. Gói đăng ký client PHP `hitechcloud/id-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12; bản thân API không cần khoá.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-id-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-id-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Gói thêm gì vào Laravel: Authorization code; Tài khoản dịch vụ; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-id-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-id-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/id-laravel)](https://packagist.org/packages/hitechcloud/id-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/id-sdk`](https://github.com/hitechcloudvn/hitechcloud-id-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/id-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-id.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Id\IdClient;
use HiTechCloud\Laravel\Id\Facades\Id;

$result = Id::client()->discovery->getOpenidConfiguration();

// hoặc inject client
public function show(IdClient $client) { return $client->discovery->getOpenidConfiguration(); }
```

Lỗi là lớp con của `HiTechCloud\Id\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `discovery` | 2 | Tài liệu discovery OIDC; Bộ khoá JWKS để xác minh id_token |
| `token` | 6 | Đổi code lấy token; Làm mới token; Token máy cho service account; Hỏi kết quả luồng thiết bị |
| `userinfo` | 1 | Thông tin người dùng theo access token |
| `registration` | 1 | Đăng ký động RFC 7591 client công khai |
| `device` | 1 | Bắt đầu đăng nhập thiết bị/CLI RFC 8628 |

Mỗi nhóm là một thuộc tính của client, ví dụ `Id::client()->discovery`. `php artisan hitechcloud:id:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-id-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Id\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
