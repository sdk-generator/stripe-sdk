<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\PostAllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentIntentsIntentBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PostAllowedPaymentMethodTypes $type;
}
