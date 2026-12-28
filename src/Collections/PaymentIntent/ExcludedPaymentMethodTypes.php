<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PaymentIntent;

use \StripeSDK\Enums\PaymentIntentExcludedPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class ExcludedPaymentMethodTypes extends TypedCollection
{
    protected PaymentIntentExcludedPaymentMethodTypes $type;
}
