<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Einvoice\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud eInvoice Connect endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/ping', 'account->ping()', ''],
        ['POST', '/invoices', 'invoices->createInvoice()', ''],
        ['GET', '/invoices/{ref_id}', 'invoices->getInvoice()', ''],
        ['POST', '/invoices/{ref_id}/publish', 'invoices->publishInvoice()', 'dangerous'],
        ['POST', '/invoices/{ref_id}/status', 'invoices->refreshInvoiceStatus()', ''],
        ['GET', '/invoices/{ref_id}/file', 'invoices->downloadInvoiceFile()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:einvoice:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud eInvoice Connect API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudEinvoice::client()->...');

        return self::SUCCESS;
    }
}
