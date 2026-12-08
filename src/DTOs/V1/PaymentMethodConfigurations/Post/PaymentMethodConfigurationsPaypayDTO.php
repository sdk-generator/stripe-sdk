<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post;

/**
 * payment_method_param
 *
 * Customers can pay with PayPay online or using the PayPay app.
 */
final class PaymentMethodConfigurationsPaypayDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post\Paypay\DisplayPreferenceDTO $display_preference;
}
