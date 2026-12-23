<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItems extends TypedCollection
{
    protected Item $type;
}
