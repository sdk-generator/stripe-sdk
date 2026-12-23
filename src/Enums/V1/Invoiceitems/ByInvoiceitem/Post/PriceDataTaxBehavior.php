<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoiceitems\ByInvoiceitem\Post;

enum PriceDataTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
