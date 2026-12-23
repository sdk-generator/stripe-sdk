<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Tax\CalculationLineItem;
use \TypedArray\TypedCollection;

final class TaxCalculationLineItemsData extends TypedCollection
{
    protected CalculationLineItem $type;
}
