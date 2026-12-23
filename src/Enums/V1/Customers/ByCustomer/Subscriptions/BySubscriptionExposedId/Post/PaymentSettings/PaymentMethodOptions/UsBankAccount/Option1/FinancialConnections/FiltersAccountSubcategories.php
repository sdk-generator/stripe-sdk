<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections;

enum FiltersAccountSubcategories: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
