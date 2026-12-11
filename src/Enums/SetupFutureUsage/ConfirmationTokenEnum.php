<?php

declare(strict_types=1);

namespace StripeSDK\Enums\SetupFutureUsage;

/**
 * Indicates that you intend to make future payments with this ConfirmationToken's payment method.
 *
 * The presence of this property will [attach the payment method](https://docs.stripe.com/payments/save-during-payment) to the PaymentIntent's Customer, if present, after the PaymentIntent is confirmed and any required actions from the user are complete.
 *
 * Used by:
 * - confirmation_token.Setup_future_usage
 * - customer_session_resource_components_resource_payment_element_resource_features.Payment_method_save_usage
 * - insights_resources_payment_evaluation_money_movement_card.Customer_presence
 * - payment_attempt_record.Customer_presence
 * - payment_intent.Setup_future_usage
 * - payment_links_resource_payment_intent_data.Setup_future_usage
 * - payment_method_options_upi.Setup_future_usage
 * - payment_record.Customer_presence
 * - V1.Checkout.Sessions.Post.Payment_intent_data.Setup_future_usage
 * - V1.Checkout.Sessions.Post.Payment_method_options.Card.Setup_future_usage
 * - V1.CustomerSessions.Post.Components.Payment_element.Features.Payment_method_save_usage
 * - V1.PaymentIntents.Post.Setup_future_usage
 * - and 5 more
 */
enum ConfirmationTokenEnum: string
{
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
