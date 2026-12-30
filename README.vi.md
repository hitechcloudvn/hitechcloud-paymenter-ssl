<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Chứng chỉ SSL cho Paymenter: Extension Paymenter bán Chứng chỉ SSL của HiTechCloud: hoá đơn trả xong là đặt dịch vụ"></p>

# HiTechCloud Chứng chỉ SSL cho Paymenter

[English](README.md) · **Tiếng Việt**

Server extension Paymenter `HiTechCloudSsl` để bán lại chứng chỉ SSL Sectigo và các hãng khác của HiTechCloud. Khi khách trả hoá đơn đầu tiên trên Paymenter, extension đặt dịch vụ trên tài khoản [my.hitechcloud.vn](https://my.hitechcloud.vn) của bạn qua User API công khai và trả bằng số dư; hoá đơn gia hạn được trả thì dịch vụ cũng gia hạn. Dựng từ [hitechcloud-paymenter-core](https://github.com/hitechcloudvn/hitechcloud-paymenter-core), đã đóng gói trong zip phát hành.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-paymenter-ssl-vi.pptx), [PDF](docs/presentation/hitechcloud-paymenter-ssl-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Extension Paymenter làm được gì: Đặt đơn khi trả lần đầu; Tab HiTechCloud; Gia hạn theo hoá đơn; Nhập bằng artisan; Tạm ngưng minh bạch; Nâng cấp và chấm dứt"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Trả hoá đơn đầu → Đặt đơn và trả tiền → Đã đặt chứng chỉ → Trả hoá đơn gia hạn"></p>

## Yêu cầu

Paymenter 1.6+, PHP 8.3+, tài khoản my.hitechcloud.vn có token cá nhân (`hbuat_…`) và đủ số dư.

## Cài đặt

1. Tải `hitechcloud-paymenter-ssl-vX.Y.Z.zip` ở [Releases](https://github.com/hitechcloudvn/hitechcloud-paymenter-ssl/releases), giải nén vào `extensions/Servers/` (được `extensions/Servers/HiTechCloudSsl/`, thư viện kèm trong `lib/`; Guzzle dùng của Paymenter).
2. Admin → Servers → New: extension **HiTechCloud SSL Certificates**. Môi trường **OTE sandbox** trước, token, *trả bằng số dư*, *gia hạn khi khách trả tiền*. Lưu; kết nối được kiểm tra.
3. Nhập sản phẩm: `php artisan hitechcloud:import ssl --server=<mã server> --markup=1.2 --rounding=1000 --currency=VND` (thêm `--rate=` nếu tiền tệ không phải VND, `--publish` để hiện ngay, `--dry-run` để xem trước). Hoặc tự tạo sản phẩm và chọn sản phẩm HiTechCloud trong phần cài đặt server.

## Ánh xạ chức năng

| Paymenter | HiTechCloud User API |
|---|---|
| `createServer` (trả hoá đơn đầu) | `POST /order/{product_id}` với chu kỳ của gói, hostname/tên miền và tuỳ chọn cấu hình, rồi `POST /invoice/{id}/credit`. Mã được lưu ở thuộc tính dịch vụ; thử lại sau khi trả tiền lỗi chỉ trả hoá đơn đang mở. |
| Trả hoá đơn gia hạn | Listener `Invoice\Paid` → `POST /service/{id}/renew` + trả số dư (Paymenter không có hook gia hạn; có thể tắt) |
| `suspendServer` / `unsuspendServer` | User API không hỗ trợ: module **báo lỗi**, trừ khi sản phẩm đặt chế độ tạm ngưng "chỉ cục bộ" (dịch vụ gốc vẫn chạy và vẫn tính tiền). |
| `terminateServer` | `POST /service/{id}/cancel` `immediate=true` (bỏ qua nếu gốc đã huỷ) |
| `upgradeServer` | `POST /service/{id}/upgrade` với sản phẩm HiTechCloud của gói mới + trả số dư |
| `getActions` | Trạng thái / hạn kế tiếp / tên miền / IP của dịch vụ gốc, tab HiTechCloud dữ liệu chỉ đọc |
| `testConfig` | `GET /details` |
| `php artisan hitechcloud:import` | Sản phẩm của nhóm, giá đã cộng markup, mỗi chu kỳ một gói (1/3/6 tháng, 1–5 năm) |

## Giới hạn

- Thao tác User API không có sẽ **báo lỗi rõ ràng**, không giả thành công.
- Dịch vụ gốc tính tiền vào tài khoản HiTechCloud của bạn từ lúc tạo, không phụ thuộc khách đã trả bạn hay chưa.
- Gói phải là 1/3/6 tháng hoặc 1–5 năm; chu kỳ khác bị từ chối trước khi đặt mua.
- Trên OTE, thao tác ghi được mô phỏng và vài endpoint trả `501 ote_not_simulated`.

## Đã kiểm thử

Extension này **chưa** chạy đầu-cuối trong Paymenter; nó dựng từ cùng lõi với extension Storage (đã thử đầu-cuối). Các lời gọi lõi mà nó dùng đã chạy trên OTE (27/12/2026, tài khoản sandbox): đặt mua sản phẩm 1698 + trả bằng số dư, xem chi tiết, gia hạn + trả số dư, tạm ngưng bị từ chối đúng thông báo, huỷ.

CI chạy bộ kiểm thử vòng đời dùng chung của lõi trên extension này với HTTP giả lập (không gọi mạng) và nạp thử gói phát hành đã dựng.

## Giấy phép

MIT

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.vi.md)
