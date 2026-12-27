<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Einvoice\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Einvoice\EinvoiceClient.
 *
 * @property-read \HiTechCloud\Einvoice\Resources\AccountResource $account
 * @property-read \HiTechCloud\Einvoice\Resources\InvoicesResource $invoices
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Einvoice\EinvoiceClient
 */
final class Einvoice extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-einvoice';
    }

    /** The underlying client, for resource access: Einvoice::client()->account->... */
    public static function client(): \HiTechCloud\Einvoice\EinvoiceClient
    {
        /** @var \HiTechCloud\Einvoice\EinvoiceClient */
        return static::getFacadeRoot();
    }
}
