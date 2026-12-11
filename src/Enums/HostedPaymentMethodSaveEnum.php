<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Whether to save the payment method after a payment is completed for a one-time invoice or a subscription invoice when the customer already has a default payment method on the hosted invoice page.
 *
 * Used by:
 * - account_invoices_settings.Hosted_payment_method_save
 * - V1.Accounts.Post.Settings.Invoices.Hosted_payment_method_save
 * - V1.Accounts.ByAccount.Post.Settings.Invoices.Hosted_payment_method_save
 */
enum HostedPaymentMethodSaveEnum: string
{
    case Always = 'always';
    case Never_ = 'never';
    case Offer = 'offer';
}
