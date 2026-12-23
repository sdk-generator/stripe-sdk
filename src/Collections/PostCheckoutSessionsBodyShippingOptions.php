<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\ShippingOptions\Item;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyShippingOptions extends TypedCollection
{
    protected Item $type;
}
