<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionItem;
use \TypedArray\TypedCollection;

final class SubscriptionItemArray extends TypedCollection
{
    protected SubscriptionItem $type;
}
