<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post;

use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFields\Item;
use \TypedArray\TypedCollection;

final class CustomFields extends TypedCollection
{
    protected Item $type;
}
