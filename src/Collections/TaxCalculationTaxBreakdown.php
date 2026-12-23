<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxProductResourceTaxBreakdown;
use \TypedArray\TypedCollection;

final class TaxCalculationTaxBreakdown extends TypedCollection
{
    protected TaxProductResourceTaxBreakdown $type;
}
