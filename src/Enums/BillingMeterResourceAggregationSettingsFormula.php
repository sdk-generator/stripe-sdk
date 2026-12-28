<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BillingMeterResourceAggregationSettingsFormula: string
{
    case Count = 'count';
    case Last = 'last';
    case Sum = 'sum';
}
