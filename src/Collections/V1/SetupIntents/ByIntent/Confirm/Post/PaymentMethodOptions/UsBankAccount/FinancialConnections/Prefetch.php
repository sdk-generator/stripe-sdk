<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch;
use \TypedArray\TypedMap;

final class Prefetch extends TypedMap
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch $type;
}
