<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class IssuingAuthorizationMerchantData extends DTO
{
    #[Required, Length(max: 5000)]
    public string $category;

    #[Required, Length(max: 5000)]
    public string $category_code;

    #[Length(max: 5000), NullableField]
    public ?string $city;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Required, Length(max: 5000)]
    public string $network_id;

    #[Length(max: 5000), NullableField]
    public ?string $postal_code;

    #[Length(max: 5000), NullableField]
    public ?string $state;

    #[Length(max: 5000), NullableField]
    public ?string $tax_id;

    #[Length(max: 5000), NullableField]
    public ?string $terminal_id;

    #[Length(max: 5000), NullableField]
    public ?string $url;
}
