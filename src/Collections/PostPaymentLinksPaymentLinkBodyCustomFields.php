<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyCustomFields extends TypedCollection
{
    protected Item $type;
}
