<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Discount;
use \TypedArray\TypedCollection;

final class LineItemDiscounts extends TypedCollection
{
    protected string|Discount $type;
}
