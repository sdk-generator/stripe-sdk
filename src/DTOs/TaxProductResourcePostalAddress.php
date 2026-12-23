<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class TaxProductResourcePostalAddress extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $city;

    #[Required, Length(max: 5000)]
    public string $country;

    #[Length(max: 5000), NullableField]
    public ?string $line1;

    #[Length(max: 5000), NullableField]
    public ?string $line2;

    #[Length(max: 5000), NullableField]
    public ?string $postal_code;

    #[Length(max: 5000), NullableField]
    public ?string $state;
}
