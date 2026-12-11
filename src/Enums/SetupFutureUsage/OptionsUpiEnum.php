<?php

declare(strict_types=1);

namespace StripeSDK\Enums\SetupFutureUsage;

/**
 * Used by:
 * - V1.Checkout.Sessions.Post.Payment_method_options.Upi.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Acss_debit.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Au_becs_debit.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Bacs_debit.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Boleto.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Cashapp.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Nz_bank_account.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Satispay.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Sepa_debit.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Upi.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Us_bank_account.Setup_future_usage
 * - and 25 more
 */
enum OptionsUpiEnum: string
{
    case Empty_ = '';
    case None = 'none';
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
