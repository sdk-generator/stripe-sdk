<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentIntentsBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected AllowedPaymentMethodTypes $type;
}
