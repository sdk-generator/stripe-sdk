<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PaymentIntent;

use \StripeSDK\Enums\PaymentIntentAllowedPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class AllowedPaymentMethodTypes extends TypedCollection
{
    protected PaymentIntentAllowedPaymentMethodTypes $type;
}
