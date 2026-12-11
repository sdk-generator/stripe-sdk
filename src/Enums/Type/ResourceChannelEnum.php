<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of channel you would prefer to use for this 3DS Authentication. Only browser.
 *
 * Used by:
 * - three_d_secure_standalone_resource_channel.Type
 * - V1.ThreeDSecure.Authentications.Post.Channel.Type
 */
enum ResourceChannelEnum: string
{
    case Browser = 'browser';
    case ThreeRI = 'three_r_i';
}
