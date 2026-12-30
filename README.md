<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud eInvoice Connect for Laravel: Issue e-invoices from Laravel orders under your own provider account"></p>

# HiTechCloud eInvoice Connect for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud eInvoice Connect. It registers the PHP client `hitechcloud/einvoice-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-einvoice-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-einvoice-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What you get after composer require: Draft first; Publish on purpose; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-einvoice-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-einvoice-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/einvoice-laravel)](https://packagist.org/packages/hitechcloud/einvoice-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/einvoice-sdk`](https://github.com/hitechcloudvn/hitechcloud-einvoice-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/einvoice-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/einvoice-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-einvoice-config
```

The service provider and the `HiTechCloudEinvoice` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_EINVOICE_URL` | API base URL (default `https://einvoice-connect-api.hitechcloud.vn/api/v1`) |
| `HITECHCLOUD_EINVOICE_KEY` | API key |
| `HITECHCLOUD_EINVOICE_SECRET` | API secret (request signing) |
| `HITECHCLOUD_EINVOICE_TIMEOUT`, `HITECHCLOUD_EINVOICE_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-einvoice.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Einvoice\EinvoiceClient;
use HiTechCloud\Laravel\Einvoice\Facades\Einvoice;

$result = Einvoice::client()->account->ping();

// or inject the client
public function show(EinvoiceClient $client) { return $client->account->ping(); }
```

Errors are `HiTechCloud\Einvoice\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `account` | 1 | Check the key |
| `invoices` | 5 | Create a draft invoice; Invoice details with your input and computed totals; Publish the invoice under your own provider account; Refresh the tax-authority status from the provider |

Each group is a property of the client, for example `Einvoice::client()->account`. `php artisan hitechcloud:einvoice:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-einvoice-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:einvoice:ping        # check configuration and connectivity
php artisan hitechcloud:einvoice:endpoints   # list the 6 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Einvoice\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
