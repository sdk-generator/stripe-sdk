<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\CustomerSessions\Post\Components\CustomerSheet\FeaturesPaymentMethodAllowRedisplayFilters;
use \TypedArray\TypedMap;

final class PostCustomerSessionsBodyComponentsCustomerSheetFeaturesPaymentMethodAllowRedisplayFilters extends TypedMap
{
    protected FeaturesPaymentMethodAllowRedisplayFilters $type;
}
