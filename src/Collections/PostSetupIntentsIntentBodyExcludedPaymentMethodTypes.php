<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostSetupIntentsIntentBodyExcludedPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyExcludedPaymentMethodTypes extends TypedMap
{
    protected PostSetupIntentsIntentBodyExcludedPaymentMethodTypesItem $type;
}
