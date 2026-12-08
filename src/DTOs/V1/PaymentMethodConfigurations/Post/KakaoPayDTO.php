<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post;

/**
 * payment_method_param
 *
 * Kakao Pay is a popular local wallet available in South Korea.
 */
final class KakaoPayDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post\KakaoPay\DisplayPreferenceDTO $display_preference;
}
