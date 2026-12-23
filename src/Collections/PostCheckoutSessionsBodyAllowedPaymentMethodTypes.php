<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedPaymentMethodTypes2;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected AllowedPaymentMethodTypes2 $type;
}
