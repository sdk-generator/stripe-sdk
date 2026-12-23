<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodTypes;
use \TypedArray\TypedCollection;

final class SubscriptionsResourcePaymentSettingsPaymentMethodTypes extends TypedCollection
{
    protected PaymentMethodTypes $type;
}
