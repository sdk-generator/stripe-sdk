<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
