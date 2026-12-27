<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Einvoice;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Einvoice\EinvoiceClient;
use HiTechCloud\Einvoice\HttpSender;

/** Registers the HiTechCloud eInvoice Connect client, facade alias, commands. */
final class EinvoiceServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-einvoice';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-einvoice.php';
    }

    protected function clientClass(): string
    {
        return EinvoiceClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/einvoice-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new EinvoiceClient($options);
    }
}
