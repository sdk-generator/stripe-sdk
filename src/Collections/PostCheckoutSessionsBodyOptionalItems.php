<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\OptionalItems\Item;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyOptionalItems extends TypedCollection
{
    protected Item $type;
}
