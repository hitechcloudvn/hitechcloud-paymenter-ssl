# HiTechCloud SSL Certificates for Paymenter

[Tiếng Việt](README.vi.md) · Part of the [HiTechCloud reseller extensions for Paymenter](https://github.com/hitechcloudvn/hitechcloud-paymenter-core)

Paymenter server extension **`HiTechCloudSsl`** that resells HiTechCloud SSL Certificates (Sectigo and other SSL certificates) from [my.hitechcloud.vn](https://my.hitechcloud.vn) through the public User API. Your customers order and pay in Paymenter; the extension orders the service on your HiTechCloud reseller account and pays it from your account credit.

## Requirements

Paymenter 1.6+, PHP 8.3+, a my.hitechcloud.vn account with a personal access token (`hbuat_…`) and enough account credit.

## Install

1. Download `hitechcloud-paymenter-ssl-vX.Y.Z.zip` from [Releases](../../releases) and extract it into `extensions/Servers/` (you get `extensions/Servers/HiTechCloudSsl/` with the bundled libraries in `lib/`; Guzzle comes from Paymenter).
2. Admin → Servers → New: extension **HiTechCloud SSL Certificates**. Environment **OTE sandbox** first, token, *pay from account credit*, *renew on payment*. Save; the connection is tested.
3. Import products: `php artisan hitechcloud:import ssl --server=<server id> --markup=1.2 --rounding=1000 --currency=VND` (add `--rate=` if your currency is not VND, `--publish` to make them visible, `--dry-run` to preview). Or create a product by hand and pick the HiTechCloud product in its server settings.

## Function mapping

| Paymenter | HiTechCloud User API |
|---|---|
| `createServer` (first invoice paid) | `POST /order/{product_id}` with the plan's cycle, hostname/domain and config options, then `POST /invoice/{id}/credit`. Ids are stored as service properties; a retry after a failed payment only pays the open invoice. |
| Renewal invoice paid | Listener on `Invoice\Paid` → `POST /service/{id}/renew` + credit payment (Paymenter has no renewal hook; can be turned off) |
| `suspendServer` / `unsuspendServer` | Not available in the User API: the module **fails** the action unless the product is set to "local only" suspension (the upstream service then keeps running and is billed). |
| `terminateServer` | `POST /service/{id}/cancel` `immediate=true` (skipped if already cancelled upstream) |
| `upgradeServer` | `POST /service/{id}/upgrade` with the new product's HiTechCloud product + credit payment |
| `getActions` | Upstream status / next due / domain / IP as fields, a HiTechCloud tab with read-only data |
| `testConfig` | `GET /details` |
| `php artisan hitechcloud:import` | Products of the group with marked-up prices, one plan per cycle (1/3/6 months, 1–5 years) |

## Limitations (honest)

- Operations the User API does not offer **fail with a clear message** instead of pretending to succeed.
- The upstream service is billed to your HiTechCloud account when it is created, independently of your customer's payment.
- Plans must use 1/3/6 months or 1–5 years; other periods are refused before anything is ordered.
- On OTE, writes are simulated and some endpoints answer `501 ote_not_simulated`.

## Tested

This extension was **not** run end-to-end inside Paymenter; it is built from the same core as the Storage extension, which was. The engine calls it makes were run on OTE (27/12/2026, sandbox account): order of product 1698 + credit payment, details, renewal + credit payment, suspension refused with the documented error, cancellation.

CI runs the shared lifecycle test-suite of the core against this extension with a mock HTTP handler (no network), and loads the built release bundle.

## License

MIT
