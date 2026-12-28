<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post;

use \StripeSDK\Enums\PaymentIntentAllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class AllowedPaymentMethodTypes extends TypedMap
{
    protected PaymentIntentAllowedPaymentMethodTypes $type;
}
