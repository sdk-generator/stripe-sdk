<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post;

use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class LineItems extends TypedCollection
{
    protected Item $type;
}
