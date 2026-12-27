<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Einvoice\Console;

use Illuminate\Console\Command;
use HiTechCloud\Einvoice\EinvoiceClient;
use HiTechCloud\Einvoice\Exception\ApiError;

/** Checks connectivity and credentials by calling ping (GET /ping). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:einvoice:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud eInvoice Connect';

    public function handle(EinvoiceClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->account->ping();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /ping');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
