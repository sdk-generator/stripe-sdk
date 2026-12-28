<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingAuthorizationAuthenticationExemptionType: string
{
    case LowValueTransaction = 'low_value_transaction';
    case TransactionRiskAnalysis = 'transaction_risk_analysis';
    case Unknown = 'unknown';
}
