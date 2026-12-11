<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CaptureMethod;

/**
 * Used by:
 * - V1.Checkout.Sessions.Post.Payment_method_options.Paypal.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Affirm.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Afterpay_clearpay.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Alma.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Amazon_pay.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Billie.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Cashapp.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Kakao_pay.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Klarna.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Kr_card.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Link.Capture_method
 * - and 52 more
 */
enum OptionsPaypalEnum: string
{
    case Empty_ = '';
    case Manual = 'manual';
}
