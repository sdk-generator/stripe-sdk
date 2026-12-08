<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

/**
 * verifone_p400
 *
 * An object containing device type specific settings for Verifone P400 readers.
 */
final class VerifoneP400DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\VerifoneP400\P400SplashscreenDTO $splashscreen;
}
