<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch extends TypedMap
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem $type;
}
