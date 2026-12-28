<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post;

enum ForwardingSettingsType: string
{
    case FinancialAccount = 'financial_account';
    case PaymentMethod = 'payment_method';
}
