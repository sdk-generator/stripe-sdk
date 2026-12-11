<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Treasury.FinancialAccounts.ByFinancialAccount.Post.Forwarding_settings.Type
 * - V1.Treasury.FinancialAccounts.ByFinancialAccount.Close.Post.Forwarding_settings.Type
 */
enum ForwardingSettingsEnum: string
{
    case FinancialAccount = 'financial_account';
    case PaymentMethod = 'payment_method';
}
