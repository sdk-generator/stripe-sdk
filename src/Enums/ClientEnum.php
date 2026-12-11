<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The client type that the end customer will pay from
 *
 * Used by:
 * - checkout_wechat_pay_payment_method_options.Client
 * - payment_method_options_wechat_pay.Client
 * - V1.Checkout.Sessions.Post.Payment_method_options.Wechat_pay.Client
 * - V1.PaymentIntents.Post.Payment_method_options.Wechat_pay.Client
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Wechat_pay.Client
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Wechat_pay.Client
 */
enum ClientEnum: string
{
    case Android = 'android';
    case Ios = 'ios';
    case Web = 'web';
}
