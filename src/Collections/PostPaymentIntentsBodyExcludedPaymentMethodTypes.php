<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentIntentExcludedPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostPaymentIntentsBodyExcludedPaymentMethodTypes extends TypedMap
{
    protected PaymentIntentExcludedPaymentMethodTypesItem $type;
}
