<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodTypes;
use \TypedArray\TypedCollection;

final class InvoicesPaymentSettingsPaymentMethodTypes extends TypedCollection
{
    protected PaymentMethodTypes $type;
}
