<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowRedisplay;
use \TypedArray\TypedMap;

final class PostCustomerSessionsBodyComponentsPaymentElementFeaturesPaymentMethodAllowRedisplayFilters extends TypedMap
{
    protected AllowRedisplay $type;
}
