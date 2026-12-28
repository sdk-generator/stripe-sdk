<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post;

use \StripeSDK\Enums\PaymentIntentExcludedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class ExcludedPaymentMethodTypes extends TypedMap
{
    protected PaymentIntentExcludedPaymentMethodTypes $type;
}
