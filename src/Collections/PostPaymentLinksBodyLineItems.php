<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyLineItems extends TypedCollection
{
    protected Item $type;
}
