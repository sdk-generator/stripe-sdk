<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxCalculationLineItem;
use \TypedArray\TypedCollection;

final class GetTaxCalculationsCalculationLineItemsResponse200Data extends TypedCollection
{
    protected TaxCalculationLineItem $type;
}
