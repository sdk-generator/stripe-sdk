<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\PostAllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentIntentsIntentConfirmBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PostAllowedPaymentMethodTypes $type;
}
