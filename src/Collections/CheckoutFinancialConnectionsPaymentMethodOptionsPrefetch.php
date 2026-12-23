<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Prefetch;
use \TypedArray\TypedCollection;

final class CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch extends TypedCollection
{
    protected Prefetch $type;
}
