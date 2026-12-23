<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Carrier, Service, Status30, Type44};

final class IssuingCardShipping extends DTO
{
    #[Required]
    public Address $address;

    public ?IssuingCardShippingAddressValidation $address_validation;

    #[Length(max: 5000), NullableField]
    public ?string $business_name;

    public ?Carrier $carrier;

    public ?IssuingCardShippingCustoms $customs;

    public ?int $eta;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 5000), NullableField]
    public ?string $phone_number;

    public ?bool $require_signature;

    #[Required]
    public Service $service;

    public ?Status30 $status;

    #[Length(max: 5000), NullableField]
    public ?string $tracking_number;

    #[Length(max: 5000), NullableField]
    public ?string $tracking_url;

    #[Required]
    public Type44 $type;
}
