<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Service, Type43};

final class PostIssuingCardsCardBodyShipping extends DTO
{
    #[Required]
    public PostIssuingCardsCardBodyShippingAddress $address;

    public PostIssuingCardsCardBodyShippingAddressValidation $address_validation;

    #[Length(max: 50)]
    public string $business_name;

    public PostIssuingCardsCardBodyShippingCustoms $customs;

    #[Required, Length(max: 5000)]
    public string $name;

    public string $phone_number;

    public bool $require_signature;

    public Service $service;

    public Type43 $type;
}
