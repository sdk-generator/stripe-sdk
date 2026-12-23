<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum OutboundTransfersPaymentMethodDetailsType: string
{
    case FinancialAccount = 'financial_account';
    case UsBankAccount = 'us_bank_account';
}
