<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\LinkAccountSessions\Post;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch;
use \TypedArray\TypedMap;

final class Prefetch extends TypedMap
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch $type;
}
