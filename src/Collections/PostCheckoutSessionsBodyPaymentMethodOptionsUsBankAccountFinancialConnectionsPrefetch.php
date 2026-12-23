<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\UsBankAccount\FinancialConnectionsPrefetch;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch extends TypedMap
{
    protected FinancialConnectionsPrefetch $type;
}
