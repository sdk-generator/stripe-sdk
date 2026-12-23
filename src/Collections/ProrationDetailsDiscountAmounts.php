<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\DiscountsResourceDiscountAmount;
use \TypedArray\TypedCollection;

final class ProrationDetailsDiscountAmounts extends TypedCollection
{
    protected DiscountsResourceDiscountAmount $type;
}
