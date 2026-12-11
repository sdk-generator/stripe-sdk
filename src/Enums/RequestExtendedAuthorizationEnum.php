<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Request ability to [capture beyond the standard authorization validity window](/payments/extended-authorization) for this CheckoutSession.
 *
 * Used by:
 * - checkout_card_payment_method_options.Request_extended_authorization
 * - checkout_card_payment_method_options.Request_incremental_authorization
 * - checkout_card_payment_method_options.Request_multicapture
 * - checkout_card_payment_method_options.Request_overcapture
 * - payment_intent_payment_method_options_card.Request_extended_authorization
 * - payment_intent_payment_method_options_card.Request_incremental_authorization
 * - payment_intent_payment_method_options_card.Request_multicapture
 * - payment_intent_payment_method_options_card.Request_overcapture
 * - V1.Checkout.Sessions.Post.Payment_method_options.Card.Request_extended_authorization
 * - V1.Checkout.Sessions.Post.Payment_method_options.Card.Request_incremental_authorization
 * - V1.Checkout.Sessions.Post.Payment_method_options.Card.Request_multicapture
 * - V1.Checkout.Sessions.Post.Payment_method_options.Card.Request_overcapture
 * - and 12 more
 */
enum RequestExtendedAuthorizationEnum: string
{
    case IfAvailable = 'if_available';
    case Never_ = 'never';
}
