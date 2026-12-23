<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\SubscriptionItem;
use \TypedArray\TypedCollection;

final class GetSubscriptionItemsResponse200Data extends TypedCollection
{
    protected SubscriptionItem $type;
}
