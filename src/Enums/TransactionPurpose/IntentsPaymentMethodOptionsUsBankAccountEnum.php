<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TransactionPurpose;

/**
 * Used by:
 * - V1.PaymentIntents.Post.Payment_method_options.Us_bank_account.Transaction_purpose
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Us_bank_account.Transaction_purpose
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Us_bank_account.Transaction_purpose
 */
enum IntentsPaymentMethodOptionsUsBankAccountEnum: string
{
    case Empty_ = '';
    case Goods = 'goods';
    case Other = 'other';
    case Services = 'services';
    case Unspecified = 'unspecified';
}
