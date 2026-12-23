<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\CustomerSessions\Post\Components\PaymentElement\FeaturesPaymentMethodAllowRedisplayFilters;
use \TypedArray\TypedMap;

final class PostCustomerSessionsBodyComponentsPaymentElementFeaturesPaymentMethodAllowRedisplayFilters extends TypedMap
{
    protected FeaturesPaymentMethodAllowRedisplayFilters $type;
}
