<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\TaxProductResourceLineItemTaxBreakdown;
use \TypedArray\TypedCollection;

final class TaxCalculationLineItemTaxBreakdown extends TypedCollection
{
    protected TaxProductResourceLineItemTaxBreakdown $type;
}
