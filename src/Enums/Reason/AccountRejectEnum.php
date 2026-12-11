<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * The reason for rejecting the account. Can be `fraud_payment_method_casher`, `fraud_payment_method_tester`, `fraud_no_intent_to_fulfill`, `fraud_other`, `credit`, `terms_of_service`, or `other`.
 *
 * Used by:
 * - V1.Accounts.ByAccount.Reject.Post.Reason
 */
enum AccountRejectEnum: string
{
    case Credit = 'credit';
    case FraudNoIntentToFulfill = 'fraud_no_intent_to_fulfill';
    case FraudOther = 'fraud_other';
    case FraudPaymentMethodCasher = 'fraud_payment_method_casher';
    case FraudPaymentMethodTester = 'fraud_payment_method_tester';
    case Other = 'other';
    case TermsOfService = 'terms_of_service';
}
