<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentFlowsPrivatePaymentMethodsFinancialConnectionsCommonLinkedAccountOptionsFiltersAccountSubcategories: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
