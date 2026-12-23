<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\LineItemsDiscountAmount;
use \TypedArray\TypedCollection;

final class QuotesResourceTotalDetailsResourceBreakdownDiscounts extends TypedCollection
{
    protected LineItemsDiscountAmount $type;
}
