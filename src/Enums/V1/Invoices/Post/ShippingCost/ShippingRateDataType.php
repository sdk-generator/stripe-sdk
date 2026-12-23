<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\Post\ShippingCost;

enum ShippingRateDataType: string
{
    case FixedAmount = 'fixed_amount';
}
