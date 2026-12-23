<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes extends TypedMap
{
    protected PaymentMethodTypes $type;
}
