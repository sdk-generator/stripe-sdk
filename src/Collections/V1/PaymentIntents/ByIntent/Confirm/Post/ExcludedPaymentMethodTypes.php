<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\ExcludedPaymentMethodTypes\Item;
use \TypedArray\TypedMap;

final class ExcludedPaymentMethodTypes extends TypedMap
{
    protected Item $type;
}
