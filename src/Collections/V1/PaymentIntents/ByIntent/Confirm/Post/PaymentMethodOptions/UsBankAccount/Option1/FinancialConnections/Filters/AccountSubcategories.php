<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\Filters;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories;
use \TypedArray\TypedCollection;

final class AccountSubcategories extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories $type;
}
