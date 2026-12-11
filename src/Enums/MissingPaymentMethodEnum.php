<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates how the subscription should change when the trial ends if the user did not provide a payment method.
 *
 * Used by:
 * - subscriptions_resource_trial_settings_end_behavior.Missing_payment_method
 * - subscriptions_trials_resource_end_behavior.Missing_payment_method
 * - V1.Checkout.Sessions.Post.Subscription_data.Trial_settings.End_behavior.Missing_payment_method
 * - V1.Customers.ByCustomer.Subscriptions.Post.Trial_settings.End_behavior.Missing_payment_method
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Trial_settings.End_behavior.Missing_payment_method
 * - V1.PaymentLinks.Post.Subscription_data.Trial_settings.End_behavior.Missing_payment_method
 * - V1.PaymentLinks.ByPaymentLink.Post.Subscription_data.Trial_settings.End_behavior.Missing_payment_method
 * - V1.Subscriptions.Post.Trial_settings.End_behavior.Missing_payment_method
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Trial_settings.End_behavior.Missing_payment_method
 */
enum MissingPaymentMethodEnum: string
{
    case Cancel = 'cancel';
    case CreateInvoice = 'create_invoice';
    case Pause = 'pause';
}
