<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\Post\ShippingOptions\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksBodyShippingOptions extends TypedCollection
{
    protected Item $type;
}
