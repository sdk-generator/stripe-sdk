<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class PaymentIntentAllowedPaymentMethodTypes extends TypedCollection
{
    protected AllowedPaymentMethodTypes $type;
}
