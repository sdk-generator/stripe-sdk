<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * Selected network to process this payment intent on. Depends on the available networks of the card attached to the payment intent. Can be only set confirm-time.
 *
 * Used by:
 * - payment_intent_payment_method_options_card.Network
 * - setup_intent_payment_method_options_card.Network
 * - subscription_payment_method_options_card.Network
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_settings.Payment_method_options.Card.Network
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_settings.Payment_method_options.Card.Network
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Network
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Network
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Network
 * - V1.SetupIntents.Post.Payment_method_options.Card.Network
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Card.Network
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Network
 * - V1.Subscriptions.Post.Payment_settings.Payment_method_options.Card.Network
 * - and 1 more
 */
enum OptionsCardEnum: string
{
    case Amex = 'amex';
    case CartesBancaires = 'cartes_bancaires';
    case Diners = 'diners';
    case Discover = 'discover';
    case EftposAu = 'eftpos_au';
    case Girocard = 'girocard';
    case Interac = 'interac';
    case Jcb = 'jcb';
    case Link = 'link';
    case Mastercard = 'mastercard';
    case Unionpay = 'unionpay';
    case Unknown = 'unknown';
    case Visa = 'visa';
}
