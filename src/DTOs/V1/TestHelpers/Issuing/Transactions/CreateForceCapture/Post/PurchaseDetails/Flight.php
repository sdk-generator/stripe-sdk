<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateForceCapture\Post\PurchaseDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFlightSegments;

final class Flight extends DTO
{
    public int $departure_at;

    #[Length(max: 5000)]
    public string $passenger_name;

    public bool $refundable;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFlightSegments $segments;

    #[Length(max: 5000)]
    public string $travel_agency;
}
