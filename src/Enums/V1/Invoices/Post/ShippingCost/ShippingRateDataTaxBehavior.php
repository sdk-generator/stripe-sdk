<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\Post\ShippingCost;

enum ShippingRateDataTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
