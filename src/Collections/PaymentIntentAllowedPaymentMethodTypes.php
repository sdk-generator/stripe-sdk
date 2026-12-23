<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentIntentAllowedPaymentMethodTypes as PaymentIntentAllowedPaymentMethodTypes2;
use \TypedArray\TypedCollection;

final class PaymentIntentAllowedPaymentMethodTypes extends TypedCollection
{
    protected PaymentIntentAllowedPaymentMethodTypes2 $type;
}
