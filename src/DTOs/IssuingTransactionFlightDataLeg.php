<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingTransactionFlightDataLeg extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $arrival_airport_code;

    #[Length(max: 5000), NullableField]
    public ?string $carrier;

    #[Length(max: 5000), NullableField]
    public ?string $departure_airport_code;

    #[Length(max: 5000), NullableField]
    public ?string $flight_number;

    #[Length(max: 5000), NullableField]
    public ?string $service_class;

    public ?bool $stopover_allowed;
}
