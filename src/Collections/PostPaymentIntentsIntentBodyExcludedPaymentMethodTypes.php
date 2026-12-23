<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\ExcludedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostPaymentIntentsIntentBodyExcludedPaymentMethodTypes extends TypedMap
{
    protected ExcludedPaymentMethodTypes $type;
}
