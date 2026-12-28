<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ClimateRemovalsLocation extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $city;

    #[Required, Length(max: 5000)]
    public string $country;

    public ?float $latitude;

    public ?float $longitude;

    #[Length(max: 5000), NullableField]
    public ?string $region;
}
