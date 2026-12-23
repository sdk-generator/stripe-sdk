<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Payto\Option1;

enum MandateOptionsPurpose: string
{
    case DependantSupport = 'dependant_support';
    case Government = 'government';
    case Loan = 'loan';
    case Mortgage = 'mortgage';
    case Other = 'other';
    case Pension = 'pension';
    case Personal = 'personal';
    case Retail = 'retail';
    case Salary = 'salary';
    case Tax = 'tax';
    case Utility = 'utility';
}
