<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * We strongly recommend that you rely on our SCA Engine to automatically prompt your customers for authentication based on risk level and [other requirements](https://docs.stripe.com/strong-customer-authentication). However, if you wish to request 3D Secure based on logic from your own fraud engine, provide this option. If not provided, this value defaults to `automatic`. Read our guide on [manually requesting 3D Secure](https://docs.stripe.com/payments/3d-secure/authentication-flow#manual-three-ds) for more information on how this configuration interacts with Radar and our SCA Engine.
 *
 * Used by:
 * - checkout_card_payment_method_options.Request_three_d_secure
 * - invoice_payment_method_options_card.Request_three_d_secure
 * - payment_intent_payment_method_options_card.Request_three_d_secure
 * - setup_intent_payment_method_options_card.Request_three_d_secure
 * - subscription_payment_method_options_card.Request_three_d_secure
 * - V1.Checkout.Sessions.Post.Payment_method_options.Card.Request_three_d_secure
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Card.Request_three_d_secure
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Card.Request_three_d_secure
 * - V1.Invoices.Post.Payment_settings.Payment_method_options.Card.Request_three_d_secure
 * - V1.Invoices.ByInvoice.Post.Payment_settings.Payment_method_options.Card.Request_three_d_secure
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Request_three_d_secure
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Request_three_d_secure
 * - and 6 more
 */
enum RequestThreeDSecureEnum: string
{
    case Any = 'any';
    case Automatic = 'automatic';
    case Challenge = 'challenge';
}
