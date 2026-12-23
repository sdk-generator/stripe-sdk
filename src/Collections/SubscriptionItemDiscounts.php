<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Discount;
use \TypedArray\TypedCollection;

final class SubscriptionItemDiscounts extends TypedCollection
{
    protected string|Discount $type;
}
