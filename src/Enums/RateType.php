<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RateType: string
{
    case FlatAmount = 'flat_amount';
    case Percentage = 'percentage';
}
