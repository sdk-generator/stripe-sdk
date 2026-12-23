<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\CollectedInformation\ShippingDetails;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Address extends DTO
{
    #[Length(max: 5000)]
    public string $city;

    #[Required, Length(max: 5000)]
    public string $country;

    #[Required, Length(max: 5000)]
    public string $line1;

    #[Length(max: 5000)]
    public string $line2;

    #[Length(max: 5000)]
    public string $postal_code;

    #[Length(max: 5000)]
    public string $state;
}
