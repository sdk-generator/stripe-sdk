<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post;

/**
 * payment_method_param
 *
 * Unified Payment Interface (UPI) is India's leading payment method with exponential growth since it launched in 2016.
 */
final class ByConfigurationUpiDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\Upi\DisplayPreferenceDTO $display_preference;
}
