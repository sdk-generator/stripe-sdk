<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\Channel;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Browser extends DTO
{
    #[Required, Length(max: 2048)]
    public string $accept_header;

    public int $color_depth;

    #[Length(max: 64)]
    public string $device_id;

    #[Required, Length(max: 45)]
    public string $ip_address;

    public bool $java_enabled;

    #[Required]
    public bool $javascript_enabled;

    #[Required, Length(max: 35)]
    public string $language;

    public int $screen_height;

    public int $screen_width;

    public int $timezone_offset;

    #[Required, Length(max: 2048)]
    public string $user_agent;
}
