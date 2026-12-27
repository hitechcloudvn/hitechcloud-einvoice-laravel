# HiTechCloud eInvoice Connect cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud eInvoice Connect](https://github.com/hitechcloudvn/hitechcloud-einvoice-sdk) (`hitechcloud/einvoice-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-einvoice-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-einvoice-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/einvoice-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-einvoice-config
```

Service provider và facade `HiTechCloudEinvoice` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_EINVOICE_URL` | Địa chỉ API (mặc định `https://einvoice-connect-api.hitechcloud.vn/api/v1`) |
| `HITECHCLOUD_EINVOICE_KEY` | Khoá API |
| `HITECHCLOUD_EINVOICE_SECRET` | Secret ký request |
| `HITECHCLOUD_EINVOICE_TIMEOUT`, `HITECHCLOUD_EINVOICE_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Einvoice\Facades\Einvoice;

$result = Einvoice::client()->account->ping();
```

Lỗi là lớp con của `HiTechCloud\Einvoice\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:einvoice:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:einvoice:endpoints   # liệt kê 6 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
