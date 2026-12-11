<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Configure whether Stripe updates `subscription.default_payment_method` when payment succeeds. Defaults to `off`.
 *
 * Used by:
 * - subscriptions_resource_payment_settings.Save_default_payment_method
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Save_default_payment_method
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Save_default_payment_method
 * - V1.Subscriptions.Post.Payment_settings.Save_default_payment_method
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Save_default_payment_method
 */
enum SaveDefaultPaymentMethodEnum: string
{
    case Off = 'off';
    case OnSubscription = 'on_subscription';
}
