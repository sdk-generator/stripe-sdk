<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionItem;
use \TypedArray\TypedCollection;

final class GetSubscriptionItemsResponse200Data extends TypedCollection
{
    protected SubscriptionItem $type;
}
