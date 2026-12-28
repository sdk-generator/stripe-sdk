<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ChargeFraudDetails extends DTO
{
    #[Length(max: 5000)]
    public string $stripe_report;

    #[Length(max: 5000)]
    public string $user_report;
}
