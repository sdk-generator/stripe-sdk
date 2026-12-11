<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Currency supported by the bank account. Returned when the Session is in `setup` mode.
 *
 * Used by:
 * - checkout_acss_debit_payment_method_options.Currency
 * - setup_intent_payment_method_options_acss_debit.Currency
 * - V1.Checkout.Sessions.Post.Payment_method_options.Acss_debit.Currency
 * - V1.SetupIntents.Post.Payment_method_options.Acss_debit.Currency
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Acss_debit.Currency
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Acss_debit.Currency
 */
enum CurrencyEnum: string
{
    case Cad = 'cad';
    case Usd = 'usd';
}
