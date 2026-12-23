<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Tax\CalculationLineItem;
use \TypedArray\TypedCollection;

final class GetTaxCalculationsCalculationLineItemsResponse200Data extends TypedCollection
{
    protected CalculationLineItem $type;
}
