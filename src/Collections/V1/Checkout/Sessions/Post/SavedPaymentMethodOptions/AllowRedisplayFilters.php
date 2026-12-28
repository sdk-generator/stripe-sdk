<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\Post\SavedPaymentMethodOptions;

use \StripeSDK\Enums\PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters;
use \TypedArray\TypedMap;

final class AllowRedisplayFilters extends TypedMap
{
    protected PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters $type;
}
