<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\CustomerSessions\Post\Components\MobilePaymentElement\FeaturesPaymentMethodAllowRedisplayFilters;
use \TypedArray\TypedMap;

final class PostCustomerSessionsBodyComponentsMobilePaymentElementFeaturesPaymentMethodAllowRedisplayFilters extends TypedMap
{
    protected FeaturesPaymentMethodAllowRedisplayFilters $type;
}
