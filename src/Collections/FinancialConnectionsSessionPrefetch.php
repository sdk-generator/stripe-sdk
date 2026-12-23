<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem;
use \TypedArray\TypedCollection;

final class FinancialConnectionsSessionPrefetch extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem $type;
}
