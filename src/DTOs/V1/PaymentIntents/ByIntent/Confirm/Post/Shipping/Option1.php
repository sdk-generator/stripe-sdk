<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\Shipping;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\Shipping\Option1\Address;

final class Option1 extends DTO
{
    #[Required]
    public Address $address;

    #[Length(max: 5000)]
    public string $carrier;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $phone;

    #[Length(max: 5000)]
    public string $tracking_number;
}
