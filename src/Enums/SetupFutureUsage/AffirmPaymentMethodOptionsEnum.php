<?php

declare(strict_types=1);

namespace StripeSDK\Enums\SetupFutureUsage;

/**
 * Indicates that you intend to make future payments with this PaymentIntent's payment method.
 *
 * If you provide a Customer with the PaymentIntent, you can use this parameter to [attach the payment method](/payments/save-during-payment) to the Customer after the PaymentIntent is confirmed and the customer completes any required actions. If you don't provide a Customer, you can still [attach](/api/payment_methods/attach) the payment method to a Customer after the transaction completes.
 *
 * If the payment method is `card_present` and isn't a digital wallet, Stripe creates and attaches a [generated_card](/api/charges/object#charge_object-payment_method_details-card_present-generated_card) payment method representing the card to the Customer instead.
 *
 * When processing card payments, Stripe uses `setup_future_usage` to help you comply with regional legislation and network rules, such as [SCA](/strong-customer-authentication).
 *
 * Used by:
 * - checkout_affirm_payment_method_options.Setup_future_usage
 * - checkout_afterpay_clearpay_payment_method_options.Setup_future_usage
 * - checkout_alipay_payment_method_options.Setup_future_usage
 * - checkout_au_becs_debit_payment_method_options.Setup_future_usage
 * - checkout_cashapp_payment_method_options.Setup_future_usage
 * - checkout_customer_balance_payment_method_options.Setup_future_usage
 * - checkout_eps_payment_method_options.Setup_future_usage
 * - checkout_fpx_payment_method_options.Setup_future_usage
 * - checkout_giropay_payment_method_options.Setup_future_usage
 * - checkout_grab_pay_payment_method_options.Setup_future_usage
 * - checkout_ideal_payment_method_options.Setup_future_usage
 * - checkout_konbini_payment_method_options.Setup_future_usage
 * - and 125 more
 */
enum AffirmPaymentMethodOptionsEnum: string
{
    case None = 'none';
}
