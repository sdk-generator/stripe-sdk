<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Tax;

enum CalculationLineItemTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
