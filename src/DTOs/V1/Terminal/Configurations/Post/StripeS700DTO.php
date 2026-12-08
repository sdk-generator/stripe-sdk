<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

/**
 * stripe_s700
 *
 * An object containing device type specific settings for Stripe S700 readers.
 */
final class StripeS700DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\StripeS700\S700SplashscreenDTO $splashscreen;
}
