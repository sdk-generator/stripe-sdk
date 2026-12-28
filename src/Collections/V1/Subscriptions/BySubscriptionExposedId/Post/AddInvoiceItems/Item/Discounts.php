<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class Discounts extends TypedCollection
{
    protected Item $type;
}
