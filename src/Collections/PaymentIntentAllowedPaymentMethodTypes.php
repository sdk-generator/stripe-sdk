<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentIntentAllowedPaymentMethodTypesItem;
use \TypedArray\TypedCollection;

final class PaymentIntentAllowedPaymentMethodTypes extends TypedCollection
{
    protected PaymentIntentAllowedPaymentMethodTypesItem $type;
}
