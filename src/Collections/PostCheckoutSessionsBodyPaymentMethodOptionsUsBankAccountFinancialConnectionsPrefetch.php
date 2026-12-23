<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch extends TypedMap
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem $type;
}
