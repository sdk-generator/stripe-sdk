<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingNetworkTokenWalletProviderSuggestedDecision: string
{
    case Approve = 'approve';
    case Decline = 'decline';
    case RequireAuth = 'require_auth';
}
