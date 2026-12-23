<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostCheckoutSessionsBodyCustomFields extends TypedCollection
{
    protected Item $type;
}
