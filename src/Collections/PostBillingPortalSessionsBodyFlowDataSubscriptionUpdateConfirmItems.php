<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionUpdateConfirm\Items\Item;
use \TypedArray\TypedCollection;

final class PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirmItems extends TypedCollection
{
    protected Item $type;
}
