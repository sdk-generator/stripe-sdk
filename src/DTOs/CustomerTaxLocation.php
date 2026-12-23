<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Source;

final class CustomerTaxLocation extends DTO
{
    #[Required, Length(max: 5000)]
    public string $country;

    #[Required]
    public Source $source;

    #[Length(max: 5000), NullableField]
    public ?string $state;
}
