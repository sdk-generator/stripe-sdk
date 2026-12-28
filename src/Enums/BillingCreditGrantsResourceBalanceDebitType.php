<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BillingCreditGrantsResourceBalanceDebitType: string
{
    case CreditsApplied = 'credits_applied';
    case CreditsExpired = 'credits_expired';
    case CreditsVoided = 'credits_voided';
}
