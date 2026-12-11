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
 * - checkout_amazon_pay_payment_method_options.Setup_future_usage
 * - checkout_bancontact_payment_method_options.Setup_future_usage
 * - checkout_kakao_pay_payment_method_options.Setup_future_usage
 * - checkout_kr_card_payment_method_options.Setup_future_usage
 * - checkout_link_payment_method_options.Setup_future_usage
 * - checkout_naver_pay_payment_method_options.Setup_future_usage
 * - checkout_paypal_payment_method_options.Setup_future_usage
 * - checkout_payto_payment_method_options.Setup_future_usage
 * - checkout_pix_payment_method_options.Setup_future_usage
 * - checkout_revolut_pay_payment_method_options.Setup_future_usage
 * - checkout_twint_payment_method_options.Setup_future_usage
 * - payment_flows_private_payment_methods_kakao_pay_payment_method_options.Setup_future_usage
 * - and 31 more
 */
enum PayPaymentMethodOptionsEnum: string
{
    case None = 'none';
    case OffSession = 'off_session';
}
