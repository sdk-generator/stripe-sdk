<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\SubscriptionItem;
use \TypedArray\TypedCollection;

final class SubscriptionItemsData extends TypedCollection
{
    protected SubscriptionItem $type;
}
