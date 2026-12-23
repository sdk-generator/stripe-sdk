<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\CreatePreview\Post\InvoiceItems\Item;

enum PriceDataTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
