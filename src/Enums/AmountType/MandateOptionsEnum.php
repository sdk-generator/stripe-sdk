<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AmountType;

/**
 * Used by:
 * - V1.Checkout.Sessions.Post.Payment_method_options.Payto.Mandate_options.Amount_type
 * - V1.PaymentIntents.Post.Payment_method_options.Payto.Mandate_options.Amount_type
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Payto.Mandate_options.Amount_type
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Payto.Mandate_options.Amount_type
 * - V1.SetupIntents.Post.Payment_method_options.Payto.Mandate_options.Amount_type
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Payto.Mandate_options.Amount_type
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Payto.Mandate_options.Amount_type
 */
enum MandateOptionsEnum: string
{
    case Empty_ = '';
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
