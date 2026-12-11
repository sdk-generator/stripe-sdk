<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PaymentSchedule;

/**
 * Payment schedule for the mandate.
 *
 * Used by:
 * - checkout_acss_debit_mandate_options.Payment_schedule
 * - mandate_acss_debit.Payment_schedule
 * - payment_intent_payment_method_options_mandate_options_acss_debit.Payment_schedule
 * - setup_intent_payment_method_options_mandate_options_acss_debit.Payment_schedule
 * - V1.Checkout.Sessions.Post.Payment_method_options.Acss_debit.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.Post.Payment_method_options.Acss_debit.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Acss_debit.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Acss_debit.Mandate_options.Payment_schedule
 * - V1.SetupIntents.Post.Payment_method_options.Acss_debit.Mandate_options.Payment_schedule
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Acss_debit.Mandate_options.Payment_schedule
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Acss_debit.Mandate_options.Payment_schedule
 */
enum DebitMandateOptionsEnum: string
{
    case Combined = 'combined';
    case Interval = 'interval';
    case Sporadic = 'sporadic';
}
