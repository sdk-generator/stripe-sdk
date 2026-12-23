<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Discount;
use \TypedArray\TypedCollection;

final class SubscriptionsResourcePendingUpdateDiscounts extends TypedCollection
{
    protected string|Discount $type;
}
