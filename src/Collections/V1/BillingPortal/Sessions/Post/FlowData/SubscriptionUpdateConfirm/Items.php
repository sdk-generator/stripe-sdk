<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionUpdateConfirm;

use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionUpdateConfirm\Items\Item;
use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    protected Item $type;
}
