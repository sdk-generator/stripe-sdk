<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\Post\AddInvoiceItems\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyAddInvoiceItems extends TypedCollection
{
    protected Item $type;
}
