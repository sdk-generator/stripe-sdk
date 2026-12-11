<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The recommendation on responding to the tokenization request.
 *
 * Used by:
 * - issuing_network_token_wallet_provider.Suggested_decision
 */
enum SuggestedDecisionEnum: string
{
    case Approve = 'approve';
    case Decline = 'decline';
    case RequireAuth = 'require_auth';
}
