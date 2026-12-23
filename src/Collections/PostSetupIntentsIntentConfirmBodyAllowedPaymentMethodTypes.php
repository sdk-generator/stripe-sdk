<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentIntentAllowedPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentConfirmBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PaymentIntentAllowedPaymentMethodTypesItem $type;
}
