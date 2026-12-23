<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowRedisplayFilters;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters extends TypedMap
{
    protected AllowRedisplayFilters $type;
}
