<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SuggestedDecision: string
{
    case Approve = 'approve';
    case Decline = 'decline';
    case RequireAuth = 'require_auth';
}
