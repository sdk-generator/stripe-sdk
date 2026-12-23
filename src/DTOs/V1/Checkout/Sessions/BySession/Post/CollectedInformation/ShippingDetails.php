<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\CollectedInformation;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\CollectedInformation\ShippingDetails\Address;

final class ShippingDetails extends DTO
{
    #[Required]
    public Address $address;

    #[Required, Length(max: 255)]
    public string $name;
}
