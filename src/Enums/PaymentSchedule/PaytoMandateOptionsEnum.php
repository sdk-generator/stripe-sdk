<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PaymentSchedule;

/**
 * Used by:
 * - V1.Checkout.Sessions.Post.Payment_method_options.Payto.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.Post.Payment_method_options.Payto.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Payto.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Payto.Mandate_options.Payment_schedule
 * - V1.SetupIntents.Post.Payment_method_options.Payto.Mandate_options.Payment_schedule
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Payto.Mandate_options.Payment_schedule
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Payto.Mandate_options.Payment_schedule
 */
enum PaytoMandateOptionsEnum: string
{
    case Empty_ = '';
    case Adhoc = 'adhoc';
    case Annual = 'annual';
    case Daily = 'daily';
    case Fortnightly = 'fortnightly';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case SemiAnnual = 'semi_annual';
    case Weekly = 'weekly';
}
