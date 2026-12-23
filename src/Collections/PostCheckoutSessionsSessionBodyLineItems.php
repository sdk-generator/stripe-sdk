<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsSessionBodyLineItems extends TypedCollection
{
    protected Item $type;
}
