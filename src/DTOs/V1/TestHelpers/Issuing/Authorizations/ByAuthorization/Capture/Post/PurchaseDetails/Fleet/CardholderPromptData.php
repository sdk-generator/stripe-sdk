<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CardholderPromptData extends DTO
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
