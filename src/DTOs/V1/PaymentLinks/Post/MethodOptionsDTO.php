<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

/**
 * payment_method_options_params
 *
 * Payment-method-specific configuration.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\PaymentMethodOptions\OptionsCardDTO $card;
}
