<?php

declare(strict_types=1);

namespace StripeSDK\Enums\SetupFutureUsage;

/**
 * Used by:
 * - V1.Checkout.Sessions.Post.Payment_method_options.Blik.Setup_future_usage
 * - V1.Checkout.Sessions.Post.Payment_method_options.Paypal.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Alipay.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Amazon_pay.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Bancontact.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Blik.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Ideal.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Kakao_pay.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Kr_card.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Link.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Naver_pay.Setup_future_usage
 * - V1.PaymentIntents.Post.Payment_method_options.Paypal.Setup_future_usage
 * - and 29 more
 */
enum OptionsBlikEnum: string
{
    case Empty_ = '';
    case None = 'none';
    case OffSession = 'off_session';
}
