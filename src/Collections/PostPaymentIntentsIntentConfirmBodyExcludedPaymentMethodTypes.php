<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\ExcludedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentIntentsIntentConfirmBodyExcludedPaymentMethodTypes extends TypedMap
{
    protected ExcludedPaymentMethodTypes $type;
}
