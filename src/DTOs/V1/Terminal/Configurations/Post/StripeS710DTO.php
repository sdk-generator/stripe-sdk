<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

/**
 * stripe_s710
 *
 * An object containing device type specific settings for Stripe S710 readers.
 */
final class StripeS710DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\StripeS710\S710SplashscreenDTO $splashscreen;
}
