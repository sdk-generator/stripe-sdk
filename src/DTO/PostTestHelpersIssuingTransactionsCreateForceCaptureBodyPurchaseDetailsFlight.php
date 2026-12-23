<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFlightSegments;

final class PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFlight extends DTO
{
    public int $departure_at;

    #[Length(max: 5000)]
    public string $passenger_name;

    public bool $refundable;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFlightSegments $segments;

    #[Length(max: 5000)]
    public string $travel_agency;
}
