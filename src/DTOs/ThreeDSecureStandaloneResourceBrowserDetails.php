<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ThreeDSecureStandaloneResourceBrowserDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public string $accept_header;

    public int $color_depth;

    #[Required, Length(max: 5000)]
    public string $ip_address;

    public bool $java_enabled;

    #[Required]
    public bool $javascript_enabled;

    #[Required, Length(max: 5000)]
    public string $language;

    public int $screen_height;

    public int $screen_width;

    public int $timezone_offset;

    #[Required, Length(max: 5000)]
    public string $user_agent;
}
