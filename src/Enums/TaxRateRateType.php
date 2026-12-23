<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxRateRateType: string
{
    case FlatAmount = 'flat_amount';
    case Percentage = 'percentage';
}
