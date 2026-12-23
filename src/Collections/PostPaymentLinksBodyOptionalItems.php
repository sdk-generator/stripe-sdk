<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\OptionalItems\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyOptionalItems extends TypedCollection
{
    protected Item $type;
}
