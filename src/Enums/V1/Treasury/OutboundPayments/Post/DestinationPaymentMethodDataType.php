<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\OutboundPayments\Post;

enum DestinationPaymentMethodDataType: string
{
    case FinancialAccount = 'financial_account';
    case UsBankAccount = 'us_bank_account';
}
