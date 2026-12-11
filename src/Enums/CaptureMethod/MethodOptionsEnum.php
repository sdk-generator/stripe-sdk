<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CaptureMethod;

/**
 * Controls when the funds will be captured from the customer's account.
 *
 * Used by:
 * - checkout_affirm_payment_method_options.Capture_method
 * - checkout_afterpay_clearpay_payment_method_options.Capture_method
 * - checkout_alma_payment_method_options.Capture_method
 * - checkout_amazon_pay_payment_method_options.Capture_method
 * - checkout_billie_payment_method_options.Capture_method
 * - checkout_card_payment_method_options.Capture_method
 * - checkout_cashapp_payment_method_options.Capture_method
 * - checkout_kakao_pay_payment_method_options.Capture_method
 * - checkout_klarna_payment_method_options.Capture_method
 * - checkout_kr_card_payment_method_options.Capture_method
 * - checkout_link_payment_method_options.Capture_method
 * - checkout_mobilepay_payment_method_options.Capture_method
 * - and 50 more
 */
enum MethodOptionsEnum: string
{
    case Manual = 'manual';
}
