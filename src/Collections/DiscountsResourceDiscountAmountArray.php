<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\DiscountsResourceDiscountAmount;
use \TypedArray\TypedCollection;

final class DiscountsResourceDiscountAmountArray extends TypedCollection
{
    protected DiscountsResourceDiscountAmount $type;
}
