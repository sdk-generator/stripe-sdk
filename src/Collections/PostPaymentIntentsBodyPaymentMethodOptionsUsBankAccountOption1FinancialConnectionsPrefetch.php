<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnectionsPrefetch;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch extends TypedCollection
{
    protected FinancialConnectionsPrefetch $type;
}
