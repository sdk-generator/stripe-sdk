<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\ByInvoice\Post\ShippingCost\Option1;

enum ShippingRateDataType: string
{
    case FixedAmount = 'fixed_amount';
}
