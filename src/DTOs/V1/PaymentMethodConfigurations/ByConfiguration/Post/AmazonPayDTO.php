<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post;

/**
 * payment_method_param
 *
 * Amazon Pay is a wallet payment method that lets your customers check out the same way as on Amazon.
 */
final class AmazonPayDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\AmazonPay\DisplayPreferenceDTO $display_preference;
}
