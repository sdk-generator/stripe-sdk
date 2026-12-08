<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

/**
 * bbpos_wise_pose
 *
 * An object containing device type specific settings for BBPOS WisePOS E readers.
 */
final class WiseposEDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\BbposWiseposE\ESplashscreenDTO $splashscreen;
}
