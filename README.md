# HiTechCloud eInvoice Connect for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud eInvoice Connect PHP SDK](https://github.com/hitechcloudvn/hitechcloud-einvoice-sdk) (`hitechcloud/einvoice-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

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

The service provider and the `HiTechCloudEinvoice` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_EINVOICE_URL` | API base URL (default `https://einvoice-connect-api.hitechcloud.vn/api/v1`) |
| `HITECHCLOUD_EINVOICE_KEY` | API key |
| `HITECHCLOUD_EINVOICE_SECRET` | API secret (request signing) |
| `HITECHCLOUD_EINVOICE_TIMEOUT`, `HITECHCLOUD_EINVOICE_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\Einvoice\EinvoiceClient;
use HiTechCloud\Laravel\Einvoice\Facades\Einvoice;

$result = Einvoice::client()->account->ping();

// or inject the client
public function show(EinvoiceClient $client) { return $client->account->ping(); }
```

Errors are `HiTechCloud\Einvoice\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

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
