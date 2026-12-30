<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud eInvoice Connect cho Laravel"></p>

# Showcase: HiTechCloud eInvoice Connect cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Xuất hoá đơn điện tử từ đơn hàng Laravel bằng tài khoản nhà cung cấp của chính bạn.

Tải về: [PowerPoint](hitechcloud-einvoice-laravel-vi.pptx) · [PDF](hitechcloud-einvoice-laravel-vi.pdf)

## Một chỗ duy nhất cho client API

| Trước đây | Với dự án này |
| --- | --- |
| Cuối ngày kế toán xuất bảng tính từ Laravel | Job trong hàng đợi tạo hoá đơn nháp ngay khi đơn được thanh toán |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |

## Có gì sau lệnh composer require

<img src="images/features-vi.png" alt="Tạo nháp trước; Phát hành có chủ đích; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Gói nằm ở đâu trong ứng dụng

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Từng phần và nhiệm vụ

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/einvoice-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/einvoice-sdk | Client PHP với 6 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-einvoice.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Đưa vào chạy

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/einvoice-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-einvoice-config

# .env
HITECHCLOUD_EINVOICE_KEY=...
HITECHCLOUD_EINVOICE_SECRET=...

php artisan hitechcloud:einvoice:ping
php artisan hitechcloud:einvoice:endpoints
```

## Giới hạn cần tính trước

- **Không có sandbox.** Mỗi lần phát hành là một hoá đơn thật có giá trị pháp lý: chỉ thử với bản nháp
- **Bắt buộc khai báo IP.** Yêu cầu từ IP chưa khai báo sẽ bị từ chối; gói mặc định 300 hoá đơn mỗi tháng
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-einvoice-laravel-vi.pdf)
