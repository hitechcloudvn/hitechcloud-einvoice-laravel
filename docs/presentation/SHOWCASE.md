<p align="center"><img src="images/banner-en.png" alt="HiTechCloud eInvoice Connect for Laravel"></p>

# HiTechCloud eInvoice Connect for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Issue e-invoices from Laravel orders under your own provider account.

Download: [PowerPoint](hitechcloud-einvoice-laravel-en.pptx) · [PDF](hitechcloud-einvoice-laravel-en.pdf)

## One place for the API client

| Before | With this project |
| --- | --- |
| Accounting exports a spreadsheet from Laravel at the end of the day | A queued job creates the draft when the order is paid |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |

## What you get after composer require

<img src="images/features-en.png" alt="Draft first; Publish on purpose; Client from the container; One config file; Typed exceptions; Artisan commands">

## How the package fits in

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## The pieces and their jobs

| Part | What it does |
| --- | --- |
| hitechcloud/einvoice-laravel | This package: provider, facade, config file and commands |
| hitechcloud/einvoice-sdk | PHP client with 6 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-einvoice.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Get it running

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/einvoice-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-einvoice-config

# .env
HITECHCLOUD_EINVOICE_KEY=...
HITECHCLOUD_EINVOICE_SECRET=...

php artisan hitechcloud:einvoice:ping
php artisan hitechcloud:einvoice:endpoints
```

## Limits to plan for

- **No sandbox.** Every publish call issues a real invoice with legal effect: test with drafts only
- **IP allow-list is mandatory.** Requests from an address that is not listed are refused; default plan is 300 invoices per month
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-einvoice-laravel-en.pdf)
