<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class RadarReviewResourceLocation extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $city;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    public ?float $latitude;

    public ?float $longitude;

    #[Length(max: 5000), NullableField]
    public ?string $region;
}
