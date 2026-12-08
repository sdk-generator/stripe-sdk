<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post;

/**
 * payment_method_param
 *
 * Scalapay is a [single-use](/payments/payment-methods#usage) payment method that lets customers pay in 3 or 4 installments. Customers are redirected from your website or app, authorize the payment with Scalapay, then return to your website or app. You get [immediate notification](/payments/payment-methods#payment-notification) of whether the payment succeeded or failed.
 */
final class ByConfigurationScalapayDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\Scalapay\DisplayPreferenceDTO $display_preference;
}
