<p align="center"><img src="images/banner-en.png" alt="HiTechCloud SSL Certificates for Paymenter"></p>

# HiTechCloud SSL Certificates for Paymenter: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Paymenter extension for HiTechCloud SSL Certificates: paid invoice in, service out.

Download: [PowerPoint](hitechcloud-paymenter-ssl-en.pptx) · [PDF](hitechcloud-paymenter-ssl-en.pdf)

## Certificates sold, renewed and billed in one place

| Before | With this project |
| --- | --- |
| Certificates are ordered by hand and renewals are forgotten | createServer places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry after a failed payment only pays the open invoice |
| Customers ask support whether the certificate is issued | Status, due date, domain and IP appear as fields on the service page |

## What the Paymenter extension does

<img src="images/features-en.png" alt="Order on first payment; HiTechCloud tab; Renewal on paid invoice; Import from artisan; Explicit suspension; Upgrade and terminate">

## From paid invoice to a certificate order

<img src="images/flow-en.png" alt="First invoice paid → Order and payment → Certificate ordered → Renewal invoice paid">

## What ships in the extension

| Part | What it does |
| --- | --- |
| HiTechCloudSsl.php | Extension class of this group, built on BaseServer |
| lib/ (release zip) | hitechcloud-paymenter-core, the reseller engine and the PHP SDK with their own autoloader |
| hitechcloud:import | Artisan command: markup, rounding, currency rate, publish and dry run |
| RenewalListener | Core listener on Invoice\Paid that renews the service |

## Install on Paymenter

1. Extract the release zip into extensions/Servers/
2. Admin, Servers, New: pick the extension, OTE sandbox and token
3. Run hitechcloud:import with --dry-run, then for real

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

## Check these before you sell

- **Not run end to end in Paymenter.** Its API calls ran on OTE. The Storage extension, built from the same core, was tested in Paymenter 1.6.1
- **Fixed billing periods.** Plans must use 1, 3 or 6 months or 1 to 5 years; other periods are refused before ordering
- **Requirements.** Paymenter 1.6+, PHP 8.3+, a HiTechCloud account with a personal token and enough credit
- **Issuance happens on the portal.** The CSR and domain validation are handled on my.hitechcloud.vn after the order

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-paymenter-ssl-en.pdf)
