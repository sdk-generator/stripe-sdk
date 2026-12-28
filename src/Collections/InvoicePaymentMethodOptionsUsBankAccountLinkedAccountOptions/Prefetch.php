<?php
declare(strict_types=1);

namespace StripeSDK\Collections\InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptions;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch;
use \TypedArray\TypedCollection;

final class Prefetch extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPrefetch $type;
}
