<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentIntentExcludedPaymentMethodTypes as PaymentIntentExcludedPaymentMethodTypes2;
use \TypedArray\TypedCollection;

final class PaymentIntentExcludedPaymentMethodTypes extends TypedCollection
{
    protected PaymentIntentExcludedPaymentMethodTypes2 $type;
}
