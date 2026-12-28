<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MassTransitParkingTax extends DTO
{
    #[Required, Length(max: 5000)]
    public string $jurisdiction;
}
