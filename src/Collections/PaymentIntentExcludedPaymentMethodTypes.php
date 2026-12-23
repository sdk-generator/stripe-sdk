<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\ExcludedPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class PaymentIntentExcludedPaymentMethodTypes extends TypedCollection
{
    protected ExcludedPaymentMethodTypes $type;
}
