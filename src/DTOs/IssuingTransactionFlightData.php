<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingTransactionFlightDataLegArray;

final class IssuingTransactionFlightData extends DTO
{
    public ?int $departure_at;

    #[Length(max: 5000), NullableField]
    public ?string $passenger_name;

    public ?bool $refundable;

    public ?IssuingTransactionFlightDataLegArray $segments;

    #[Length(max: 5000), NullableField]
    public ?string $travel_agency;
}
