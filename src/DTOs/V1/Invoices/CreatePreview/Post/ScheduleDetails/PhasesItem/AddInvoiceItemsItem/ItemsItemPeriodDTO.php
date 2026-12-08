<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem;

/**
 * invoice_item_period
 */
final class ItemsItemPeriodDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'end',
        'start',
    ];

    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\Period\PeriodEndDTO $end;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\Period\PeriodStartDTO $start;
}
