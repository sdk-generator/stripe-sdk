<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

/**
 * verifone_p630
 *
 * An object containing device type specific settings for Verifone P630 readers.
 */
final class VerifoneP630DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\VerifoneP630\P630SplashscreenDTO $splashscreen;
}
