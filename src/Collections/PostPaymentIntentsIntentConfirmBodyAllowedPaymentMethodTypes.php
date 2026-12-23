<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentIntentAllowedPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostPaymentIntentsIntentConfirmBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PaymentIntentAllowedPaymentMethodTypesItem $type;
}
