<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingAuthorizationFleetCardholderPromptData extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $alphanumeric_id;

    #[Length(max: 5000), NullableField]
    public ?string $driver_id;

    public ?int $odometer;

    #[Length(max: 5000), NullableField]
    public ?string $unspecified_id;

    #[Length(max: 5000), NullableField]
    public ?string $user_id;

    #[Length(max: 5000), NullableField]
    public ?string $vehicle_number;
}
