<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsFleetCardholderPromptData extends DTO
{
    #[Length(max: 5000)]
    public string $driver_id;

    public int $odometer;

    #[Length(max: 5000)]
    public string $unspecified_id;

    #[Length(max: 5000)]
    public string $user_id;

    #[Length(max: 5000)]
    public string $vehicle_number;
}
