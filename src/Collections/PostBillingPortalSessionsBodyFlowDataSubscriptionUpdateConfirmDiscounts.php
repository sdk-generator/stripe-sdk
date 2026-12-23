<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionUpdateConfirm\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmDiscounts extends TypedCollection
{
    protected Item $type;
}
