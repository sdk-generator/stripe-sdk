<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnectionsPrefetch;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPrefetch extends TypedMap
{
    protected FinancialConnectionsPrefetch $type;
}
