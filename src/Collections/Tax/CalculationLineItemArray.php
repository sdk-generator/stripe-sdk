<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Tax;

use \StripeSDK\DTOs\Tax\CalculationLineItem;
use \TypedArray\TypedCollection;

final class CalculationLineItemArray extends TypedCollection
{
    protected CalculationLineItem $type;
}
