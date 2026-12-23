<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentIntentExcludedPaymentMethodTypesItem;
use \TypedArray\TypedCollection;

final class SetupIntentExcludedPaymentMethodTypes extends TypedCollection
{
    protected PaymentIntentExcludedPaymentMethodTypesItem $type;
}
