<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\LineItemsTaxAmount;
use \TypedArray\TypedCollection;

final class QuotesResourceTotalDetailsResourceBreakdownTaxes extends TypedCollection
{
    protected LineItemsTaxAmount $type;
}
