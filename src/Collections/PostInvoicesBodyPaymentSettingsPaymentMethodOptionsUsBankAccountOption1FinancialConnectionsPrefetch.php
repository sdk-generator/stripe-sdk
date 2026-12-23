<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Invoices\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnectionsPrefetch;
use \TypedArray\TypedCollection;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch extends TypedCollection
{
    protected FinancialConnectionsPrefetch $type;
}
