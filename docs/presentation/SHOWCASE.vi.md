<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Chứng chỉ SSL cho Paymenter"></p>

# Showcase: HiTechCloud Chứng chỉ SSL cho Paymenter

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Extension Paymenter bán Chứng chỉ SSL của HiTechCloud: hoá đơn trả xong là đặt dịch vụ.

Tải về: [PowerPoint](hitechcloud-paymenter-ssl-vi.pptx) · [PDF](hitechcloud-paymenter-ssl-vi.pdf)

## Bán, gia hạn, tính tiền chứng chỉ ở một nơi

| Trước đây | Với dự án này |
| --- | --- |
| Chứng chỉ đặt bằng tay, đến hạn lại dễ quên gia hạn | createServer tự đặt đơn và trả bằng số dư của bạn |
| Thanh toán lỗi dễ thành đặt trùng đơn | Chạy lại sau khi thanh toán lỗi chỉ trả hoá đơn còn mở |
| Khách phải hỏi hỗ trợ xem chứng chỉ đã cấp chưa | Trạng thái, hạn, tên miền và IP hiện thành trường ở trang dịch vụ |

## Extension Paymenter làm được gì

<img src="images/features-vi.png" alt="Đặt đơn khi trả lần đầu; Tab HiTechCloud; Gia hạn theo hoá đơn; Nhập bằng artisan; Tạm ngưng minh bạch; Nâng cấp và chấm dứt">

## Từ hoá đơn đã trả đến đơn chứng chỉ

<img src="images/flow-vi.png" alt="Trả hoá đơn đầu → Đặt đơn và trả tiền → Đã đặt chứng chỉ → Trả hoá đơn gia hạn">

## Extension gồm những gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| HiTechCloudSsl.php | Lớp extension của nhóm này, dựa trên BaseServer |
| lib/ (release zip) | hitechcloud-paymenter-core, engine đại lý và SDK PHP kèm autoloader riêng |
| hitechcloud:import | Lệnh artisan: markup, làm tròn, tỷ giá, publish và chạy thử |
| RenewalListener | Listener của lõi trên Invoice\Paid để gia hạn dịch vụ |

## Cài lên Paymenter

1. Giải nén zip phát hành vào extensions/Servers/
2. Admin, Servers, New: chọn extension, OTE sandbox và token
3. Chạy hitechcloud:import với --dry-run, rồi chạy thật

```bash
cd /path/to/paymenter
unzip hitechcloud-paymenter-ssl-vX.Y.Z.zip \
  -d extensions/Servers/

# Admin > Servers > New, then:
php artisan hitechcloud:import ssl \
  --server=<server id> \
  --markup=1.2 --rounding=1000 \
  --currency=VND --dry-run
```

## Cần kiểm tra trước khi bán

- **Chưa chạy trọn luồng trong Paymenter.** Lời gọi API đã chạy trên OTE. Extension Storage dựng từ cùng lõi đã thử trong Paymenter 1.6.1
- **Chu kỳ cố định.** Plan phải dùng 1, 3, 6 tháng hoặc 1 đến 5 năm; chu kỳ khác bị từ chối trước khi đặt đơn
- **Yêu cầu.** Paymenter 1.6+, PHP 8.3+, tài khoản HiTechCloud có token cá nhân và đủ số dư
- **Cấp chứng chỉ ở cổng khách.** CSR và xác thực tên miền làm ở my.hitechcloud.vn sau khi đặt đơn

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-paymenter-ssl-vi.pdf)
