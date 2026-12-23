<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type40: string
{
    case LowValueTransaction = 'low_value_transaction';
    case TransactionRiskAnalysis = 'transaction_risk_analysis';
    case Unknown = 'unknown';
}
