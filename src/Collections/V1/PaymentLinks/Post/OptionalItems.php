<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\Post;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\OptionalItems\Item;
use \TypedArray\TypedCollection;

final class OptionalItems extends TypedCollection
{
    protected Item $type;
}
