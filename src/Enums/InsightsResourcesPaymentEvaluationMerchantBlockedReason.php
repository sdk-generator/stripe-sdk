<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InsightsResourcesPaymentEvaluationMerchantBlockedReason: string
{
    case AuthenticationRequired = 'authentication_required';
    case BlockedForFraud = 'blocked_for_fraud';
    case InvalidPayment = 'invalid_payment';
    case Other = 'other';
}
