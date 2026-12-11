<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TransactionPurpose;

/**
 * The purpose of the transaction.
 *
 * Used by:
 * - payment_intent_payment_method_options_us_bank_account.Transaction_purpose
 */
enum IntentPaymentMethodOptionsUsBankAccountEnum: string
{
    case Goods = 'goods';
    case Other = 'other';
    case Services = 'services';
    case Unspecified = 'unspecified';
}
