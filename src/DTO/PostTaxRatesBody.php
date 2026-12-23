<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\TaxType2;

final class PostTaxRatesBody extends DTO
{
    public bool $active;

    #[Length(max: 5000)]
    public string $country;

    #[Length(max: 5000)]
    public string $description;

    #[Required, Length(max: 50)]
    public string $display_name;

    public StringMap $expand;

    #[Required]
    public bool $inclusive;

    #[Length(max: 50)]
    public string $jurisdiction;

    public StringMap $metadata;

    #[Required]
    public float $percentage;

    #[Length(max: 5000)]
    public string $state;

    public TaxType2 $tax_type;
}
