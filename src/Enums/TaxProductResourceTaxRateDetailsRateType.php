<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxProductResourceTaxRateDetailsRateType: string
{
    case FlatAmount = 'flat_amount';
    case Percentage = 'percentage';
}
