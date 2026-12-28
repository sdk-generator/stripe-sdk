<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\BySession\Post;

use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item;
use \TypedArray\TypedCollection;

final class ShippingOptions extends TypedCollection
{
    protected Item $type;
}
