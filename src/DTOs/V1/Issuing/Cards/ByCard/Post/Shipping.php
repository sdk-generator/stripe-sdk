<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\Shipping\{Address, AddressValidation, Customs};
use \StripeSDK\Enums\{IssuingCardShippingService, IssuingCardShippingType};

final class Shipping extends DTO
{
    #[Required]
    public Address $address;

    public AddressValidation $address_validation;

    #[Length(max: 50)]
    public string $business_name;

    public Customs $customs;

    #[Required, Length(max: 5000)]
    public string $name;

    public string $phone_number;

    public bool $require_signature;

    public IssuingCardShippingService $service;

    public IssuingCardShippingType $type;
}
