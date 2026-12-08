<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post;

/**
 * payment_method_param
 *
 * Naver Pay is a popular local wallet available in South Korea.
 */
final class NaverPayDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post\NaverPay\DisplayPreferenceDTO $display_preference;
}
