<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxCalculationLineItem;
use \TypedArray\TypedCollection;

final class TaxCalculationLineItemsData extends TypedCollection
{
    protected TaxCalculationLineItem $type;
}
