<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnectionsPrefetch;
use \TypedArray\TypedCollection;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch extends TypedCollection
{
    protected FinancialConnectionsPrefetch $type;
}
