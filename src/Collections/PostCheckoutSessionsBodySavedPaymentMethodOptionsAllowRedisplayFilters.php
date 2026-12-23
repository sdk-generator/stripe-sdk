<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\Post\SavedPaymentMethodOptionsAllowRedisplayFilters;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters extends TypedMap
{
    protected SavedPaymentMethodOptionsAllowRedisplayFilters $type;
}
