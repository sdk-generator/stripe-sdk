<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{TaxProductResourceTaxRateDetailsRateType, TaxRateJurisdictionLevel, TaxRateTaxType};

final class TaxRate extends DTO
{
    #[Required]
    public bool $active;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required, Length(max: 5000)]
    public string $display_name;

    public ?float $effective_percentage;

    public ?TaxRateFlatAmount $flat_amount;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $inclusive;

    #[Length(max: 5000), NullableField]
    public ?string $jurisdiction;

    public ?TaxRateJurisdictionLevel $jurisdiction_level;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'tax_rate';

    #[Required]
    public float $percentage;

    public ?TaxProductResourceTaxRateDetailsRateType $rate_type;

    #[Length(max: 5000), NullableField]
    public ?string $state;

    public ?TaxRateTaxType $tax_type;
}
