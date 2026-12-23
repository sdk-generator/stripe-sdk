<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData;

enum AuthenticationExemptionType: string
{
    case LowValueTransaction = 'low_value_transaction';
    case TransactionRiskAnalysis = 'transaction_risk_analysis';
    case Unknown = 'unknown';
}
