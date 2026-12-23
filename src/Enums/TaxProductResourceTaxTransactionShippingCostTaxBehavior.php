<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxProductResourceTaxTransactionShippingCostTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
