<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\PostAllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentIntentsBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PostAllowedPaymentMethodTypes $type;
}
