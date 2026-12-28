<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionUpdateConfirm;

use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionUpdateConfirm\Discounts\Item;
use \TypedArray\TypedCollection;

final class Discounts extends TypedCollection
{
    protected Item $type;
}
