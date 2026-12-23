<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type15: string
{
    case CreditsApplied = 'credits_applied';
    case CreditsExpired = 'credits_expired';
    case CreditsVoided = 'credits_voided';
}
