<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowRedisplayFilters;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters extends TypedCollection
{
    protected AllowRedisplayFilters $type;
}
