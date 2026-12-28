<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post;

use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodTypes\Item;
use \TypedArray\TypedMap;

final class PaymentMethodTypes extends TypedMap
{
    protected Item $type;
}
