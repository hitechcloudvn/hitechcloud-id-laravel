<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud ID cho Laravel"></p>

# Showcase: HiTechCloud ID cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Gọi OAuth 2.0 và OpenID Connect của HiTechCloud ID từ Laravel.

Tải về: [PowerPoint](hitechcloud-id-laravel-vi.pptx) · [PDF](hitechcloud-id-laravel-vi.pdf)

## Bớt nối dây, vẫn client đó

| Trước đây | Với dự án này |
| --- | --- |
| Đoạn làm mới token nằm lẫn trong controller | Client được inject lo đổi, làm mới và thu hồi token |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:id:ping kiểm tra cấu hình và kết nối |

## Gói thêm gì vào Laravel

<img src="images/features-vi.png" alt="Authorization code; Tài khoản dịch vụ; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Từ Composer đến lời gọi đầu tiên

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Các gói và tệp liên quan

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/id-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/id-sdk | Client PHP với 11 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-id.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Cài đặt và kiểm tra

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Chạy lệnh ping
3. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/id-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-id-config

# .env needs nothing: the API is public

php artisan hitechcloud:id:ping
php artisan hitechcloud:id:endpoints
```

## Cần lưu ý

- **Không có hàm authorize.** Bước chuyển hướng trình duyệt nằm ngoài SDK: bạn tự tạo liên kết và cặp PKCE
- **Không dùng HTTP Basic.** Client ID và secret gửi trong thân form; client công khai dùng PKCE, không có secret
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-id-laravel-vi.pdf)
