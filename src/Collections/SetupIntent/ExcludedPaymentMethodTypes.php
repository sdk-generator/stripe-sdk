<?php
declare(strict_types=1);

namespace StripeSDK\Collections\SetupIntent;

use \StripeSDK\Enums\PaymentIntentExcludedPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class ExcludedPaymentMethodTypes extends TypedCollection
{
    protected PaymentIntentExcludedPaymentMethodTypes $type;
}
