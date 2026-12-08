<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

/**
 * after_expiration_params
 *
 * Configure actions after a Checkout Session has expired. You can't set this parameter if `ui_mode` is `elements`.
 */
final class AfterExpirationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\AfterExpiration\ExpirationRecoveryDTO $recovery;
}
