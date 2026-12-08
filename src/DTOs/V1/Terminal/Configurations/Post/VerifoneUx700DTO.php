<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

/**
 * verifone_ux700
 *
 * An object containing device type specific settings for Verifone UX700 readers.
 */
final class VerifoneUx700DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\VerifoneUx700\Ux700SplashscreenDTO $splashscreen;
}
