<?php
declare(strict_types=1);

namespace StripeSDK\Collections\CheckoutFinancialConnectionsPaymentMethodOptions;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch;
use \TypedArray\TypedCollection;

final class Prefetch extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch $type;
}
