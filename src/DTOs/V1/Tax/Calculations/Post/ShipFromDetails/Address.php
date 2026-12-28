<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations\Post\ShipFromDetails;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Address extends DTO
{
    public string $city;

    #[Required, Length(max: 5000)]
    public string $country;

    public string $line1;

    public string $line2;

    public string $postal_code;

    public string $state;
}
