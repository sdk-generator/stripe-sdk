<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ShippingOptions\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyShippingOptions extends TypedCollection
{
    protected Item $type;
}
