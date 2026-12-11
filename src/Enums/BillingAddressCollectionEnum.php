<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Describes whether Checkout should collect the customer's billing address. Defaults to `auto`.
 *
 * Used by:
 * - checkout.session.Billing_address_collection
 * - payment_link.Billing_address_collection
 * - V1.Checkout.Sessions.Post.Billing_address_collection
 * - V1.PaymentLinks.Post.Billing_address_collection
 * - V1.PaymentLinks.ByPaymentLink.Post.Billing_address_collection
 */
enum BillingAddressCollectionEnum: string
{
    case Auto = 'auto';
    case Required = 'required';
}
