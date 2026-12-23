<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\ExcludedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyExcludedPaymentMethodTypes extends TypedMap
{
    protected ExcludedPaymentMethodTypes $type;
}
