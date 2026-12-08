<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ShippingOptionsDTOVariant1Item\ShippingRateData\FixedAmount\CurrencyOptionsValue;

enum TaxBehaviorEnum: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
