<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\Post;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\ShippingOptions\Item;
use \TypedArray\TypedCollection;

final class ShippingOptions extends TypedCollection
{
    protected Item $type;
}
