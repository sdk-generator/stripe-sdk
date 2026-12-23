<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Subscriptions\Post\PaymentSettings\PaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected PaymentMethodTypes $type;
}
