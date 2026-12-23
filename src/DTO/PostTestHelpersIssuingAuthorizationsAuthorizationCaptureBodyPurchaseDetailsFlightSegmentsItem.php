<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsFlightSegmentsItem extends DTO
{
    #[Length(max: 3)]
    public string $arrival_airport_code;

    #[Length(max: 5000)]
    public string $carrier;

    #[Length(max: 3)]
    public string $departure_airport_code;

    #[Length(max: 5000)]
    public string $flight_number;

    #[Length(max: 5000)]
    public string $service_class;

    public bool $stopover_allowed;
}
