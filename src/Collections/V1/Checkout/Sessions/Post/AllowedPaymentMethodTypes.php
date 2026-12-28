<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post;

use \StripeSDK\Enums\V1\Checkout\Sessions\PostAllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class AllowedPaymentMethodTypes extends TypedMap
{
    protected PostAllowedPaymentMethodTypes $type;
}
