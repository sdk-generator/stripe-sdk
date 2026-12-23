<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyLineItems extends TypedCollection
{
    protected Item $type;
}
