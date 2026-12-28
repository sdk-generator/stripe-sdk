<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Subscriptions\BySubscriptionExposedId\Post;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item;
use \TypedArray\TypedCollection;

final class AddInvoiceItems extends TypedCollection
{
    protected Item $type;
}
