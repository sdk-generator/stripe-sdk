<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductResourceJurisdictionLevel;

final class TaxProductResourceJurisdiction extends DTO
{
    #[Required, Length(max: 5000)]
    public string $country;

    #[Required, Length(max: 5000)]
    public string $display_name;

    #[Required]
    public TaxProductResourceJurisdictionLevel $level;

    #[Length(max: 5000), NullableField]
    public ?string $state;
}
