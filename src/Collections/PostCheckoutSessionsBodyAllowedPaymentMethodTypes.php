<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\PostAllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PostAllowedPaymentMethodTypes $type;
}
