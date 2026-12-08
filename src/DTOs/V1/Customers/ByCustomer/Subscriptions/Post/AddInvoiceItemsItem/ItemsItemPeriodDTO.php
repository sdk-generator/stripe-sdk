<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\AddInvoiceItemsItem;

/**
 * invoice_item_period
 */
final class ItemsItemPeriodDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'end',
        'start',
    ];

    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\AddInvoiceItemsItem\Period\PeriodEndDTO $end;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\AddInvoiceItemsItem\Period\PeriodStartDTO $start;
}
