<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\Filters;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories;
use \TypedArray\TypedMap;

final class AccountSubcategories extends TypedMap
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories $type;
}
