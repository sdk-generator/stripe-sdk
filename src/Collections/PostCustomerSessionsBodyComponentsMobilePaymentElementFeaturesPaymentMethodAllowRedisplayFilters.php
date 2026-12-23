<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodAllowRedisplayFilters;
use \TypedArray\TypedMap;

final class PostCustomerSessionsBodyComponentsMobilePaymentElementFeaturesPaymentMethodAllowRedisplayFilters extends TypedMap
{
    protected PaymentMethodAllowRedisplayFilters $type;
}
