<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

/**
 * verifone_m425
 *
 * An object containing device type specific settings for Verifone M425 readers.
 */
final class VerifoneM425DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\VerifoneM425\M425SplashscreenDTO $splashscreen;
}
