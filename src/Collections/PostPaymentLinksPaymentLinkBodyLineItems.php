<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyLineItems extends TypedCollection
{
    protected Item $type;
}
