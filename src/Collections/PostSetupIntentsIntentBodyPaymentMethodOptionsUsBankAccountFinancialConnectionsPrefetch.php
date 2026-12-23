<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\FinancialConnectionsPrefetch;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch extends TypedMap
{
    protected FinancialConnectionsPrefetch $type;
}
