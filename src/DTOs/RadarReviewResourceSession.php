<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class RadarReviewResourceSession extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $browser;

    #[Length(max: 5000), NullableField]
    public ?string $device;

    #[Length(max: 5000), NullableField]
    public ?string $platform;

    #[Length(max: 5000), NullableField]
    public ?string $version;
}
