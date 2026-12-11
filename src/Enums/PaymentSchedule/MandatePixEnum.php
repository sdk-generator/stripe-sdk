<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PaymentSchedule;

/**
 * Schedule at which the future payments will be charged.
 *
 * Used by:
 * - mandate_pix.Payment_schedule
 * - payment_method_options_mandate_options_pix.Payment_schedule
 * - subscription_payment_method_options_mandate_options_pix.Payment_schedule
 * - V1.Checkout.Sessions.Post.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.Post.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - V1.SetupIntents.Post.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Pix.Mandate_options.Payment_schedule
 * - and 2 more
 */
enum MandatePixEnum: string
{
    case Halfyearly = 'halfyearly';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case Weekly = 'weekly';
    case Yearly = 'yearly';
}
