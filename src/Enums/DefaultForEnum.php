<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - checkout_acss_debit_mandate_options.Default_forItem
 * - mandate_acss_debit.Default_forItem
 * - setup_intent_payment_method_options_mandate_options_acss_debit.Default_forItem
 * - V1.Checkout.Sessions.Post.Payment_method_options.Acss_debit.Mandate_options.Default_forItem
 * - V1.SetupIntents.Post.Payment_method_options.Acss_debit.Mandate_options.Default_forItem
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Acss_debit.Mandate_options.Default_forItem
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Acss_debit.Mandate_options.Default_forItem
 */
enum DefaultForEnum: string
{
    case Invoice = 'invoice';
    case Subscription = 'subscription';
}
