<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\Filters;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories;
use \TypedArray\TypedCollection;

final class AccountSubcategories extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsFiltersAccountSubcategories $type;
}
