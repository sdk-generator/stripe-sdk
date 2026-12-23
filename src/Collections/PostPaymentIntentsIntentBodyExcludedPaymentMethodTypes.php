<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostPaymentIntentsIntentBodyExcludedPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostPaymentIntentsIntentBodyExcludedPaymentMethodTypes extends TypedMap
{
    protected PostPaymentIntentsIntentBodyExcludedPaymentMethodTypesItem $type;
}
