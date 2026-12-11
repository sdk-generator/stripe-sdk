<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The specific exemption claimed for this authorization.
 *
 * Used by:
 * - issuing_authorization_authentication_exemption.Type
 * - V1.TestHelpers.Issuing.Authorizations.Post.Verification_data.Authentication_exemption.Type
 */
enum AuthenticationExemptionEnum: string
{
    case LowValueTransaction = 'low_value_transaction';
    case TransactionRiskAnalysis = 'transaction_risk_analysis';
    case Unknown = 'unknown';
}
