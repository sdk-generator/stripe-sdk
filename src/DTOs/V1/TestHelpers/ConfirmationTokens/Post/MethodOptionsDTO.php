<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post;

/**
 * test_payment_method_options_param
 *
 * Payment-method-specific configuration for this ConfirmationToken.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodOptions\OptionsCardDTO $card;
}
