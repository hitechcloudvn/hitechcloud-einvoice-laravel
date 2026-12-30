<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud eInvoice Connect cho Laravel: Xuất hoá đơn điện tử từ đơn hàng Laravel bằng tài khoản nhà cung cấp của chính bạn"></p>

# HiTechCloud eInvoice Connect cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud eInvoice Connect. Gói đăng ký client PHP `hitechcloud/einvoice-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-einvoice-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-einvoice-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Có gì sau lệnh composer require: Tạo nháp trước; Phát hành có chủ đích; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-einvoice-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-einvoice-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/einvoice-laravel)](https://packagist.org/packages/hitechcloud/einvoice-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/einvoice-sdk`](https://github.com/hitechcloudvn/hitechcloud-einvoice-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/einvoice-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-einvoice.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Einvoice\EinvoiceClient;
use HiTechCloud\Laravel\Einvoice\Facades\Einvoice;

$result = Einvoice::client()->account->ping();

// hoặc inject client
public function show(EinvoiceClient $client) { return $client->account->ping(); }
```

Lỗi là lớp con của `HiTechCloud\Einvoice\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `account` | 1 | Kiểm tra khoá |
| `invoices` | 5 | Tạo hoá đơn nháp; Chi tiết hoá đơn kèm dữ liệu đầu vào và tổng tiền đã tính; Phát hành hoá đơn dưới tài khoản nhà cung cấp của bạn; Cập nhật trạng thái cơ quan thuế từ nhà cung cấp |

Mỗi nhóm là một thuộc tính của client, ví dụ `Einvoice::client()->account`. `php artisan hitechcloud:einvoice:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-einvoice-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Einvoice\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
