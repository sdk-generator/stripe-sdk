<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostPaymentIntentsIntentConfirmBodyExcludedPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostPaymentIntentsIntentConfirmBodyExcludedPaymentMethodTypes extends TypedMap
{
    protected PostPaymentIntentsIntentConfirmBodyExcludedPaymentMethodTypesItem $type;
}
