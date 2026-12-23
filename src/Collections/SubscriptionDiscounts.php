<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Discount;
use \TypedArray\TypedCollection;

final class SubscriptionDiscounts extends TypedCollection
{
    protected string|Discount $type;
}
