<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostSetupIntentsIntentBodyAllowedPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PostSetupIntentsIntentBodyAllowedPaymentMethodTypesItem $type;
}
