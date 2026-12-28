<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    IssuingCardShippingCarrier, IssuingCardShippingService, IssuingCardShippingStatus, IssuingCardShippingType
};

final class IssuingCardShipping extends DTO
{
    #[Required]
    public Address $address;

    public ?IssuingCardShippingAddressValidation $address_validation;

    #[Length(max: 5000), NullableField]
    public ?string $business_name;

    public ?IssuingCardShippingCarrier $carrier;

    public ?IssuingCardShippingCustoms $customs;

    public ?int $eta;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 5000), NullableField]
    public ?string $phone_number;

    public ?bool $require_signature;

    #[Required]
    public IssuingCardShippingService $service;

    public ?IssuingCardShippingStatus $status;

    #[Length(max: 5000), NullableField]
    public ?string $tracking_number;

    #[Length(max: 5000), NullableField]
    public ?string $tracking_url;

    #[Required]
    public IssuingCardShippingType $type;
}
