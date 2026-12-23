<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowRedisplay;
use \TypedArray\TypedCollection;

final class PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters extends TypedCollection
{
    protected AllowRedisplay $type;
}
