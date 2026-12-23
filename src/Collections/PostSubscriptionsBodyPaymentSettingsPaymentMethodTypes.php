<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PostSubscriptionsBodyPaymentSettingsPaymentMethodTypesItem;
use \TypedArray\TypedMap;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected PostSubscriptionsBodyPaymentSettingsPaymentMethodTypesItem $type;
}
