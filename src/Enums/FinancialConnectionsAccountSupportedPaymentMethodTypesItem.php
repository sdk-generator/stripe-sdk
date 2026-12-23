<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum FinancialConnectionsAccountSupportedPaymentMethodTypesItem: string
{
    case Link = 'link';
    case UsBankAccount = 'us_bank_account';
}
