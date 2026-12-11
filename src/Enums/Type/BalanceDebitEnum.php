<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of debit transaction.
 *
 * Used by:
 * - billing_credit_grants_resource_balance_debit.Type
 */
enum BalanceDebitEnum: string
{
    case CreditsApplied = 'credits_applied';
    case CreditsExpired = 'credits_expired';
    case CreditsVoided = 'credits_voided';
}
