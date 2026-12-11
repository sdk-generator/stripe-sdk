<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of the account referenced.
 *
 * Used by:
 * - connect_account_reference.Type
 * - V1.Checkout.Sessions.Post.Automatic_tax.Liability.Type
 * - V1.Checkout.Sessions.Post.Invoice_creation.Invoice_data.Issuer.Type
 * - V1.Checkout.Sessions.Post.Subscription_data.Invoice_settings.Issuer.Type
 * - V1.Customers.ByCustomer.Subscriptions.Post.Automatic_tax.Liability.Type
 * - V1.Customers.ByCustomer.Subscriptions.Post.Invoice_settings.Issuer.Type
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Automatic_tax.Liability.Type
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Invoice_settings.Issuer.Type
 * - V1.Invoices.Post.Automatic_tax.Liability.Type
 * - V1.Invoices.Post.Issuer.Type
 * - V1.Invoices.CreatePreview.Post.Automatic_tax.Liability.Type
 * - V1.Invoices.CreatePreview.Post.Issuer.Type
 * - and 26 more
 */
enum AccountReferenceEnum: string
{
    case Account = 'account';
    case Self_ = 'self';
}
