<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\ShippingOptions\Item;
use \TypedArray\TypedCollection;

final class ShippingOptions extends TypedCollection
{
    protected Item $type;
}
