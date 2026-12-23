<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentIntentsIntentBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected AllowedPaymentMethodTypes $type;
}
