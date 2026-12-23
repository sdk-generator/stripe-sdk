<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item\TaxAmounts\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{JurisdictionLevel, TaxType2};

final class TaxRateData extends DTO
{
    #[Length(max: 5000)]
    public string $country;

    #[Length(max: 5000)]
    public string $description;

    #[Required, Length(max: 200)]
    public string $display_name;

    #[Required]
    public bool $inclusive;

    #[Length(max: 200)]
    public string $jurisdiction;

    public JurisdictionLevel $jurisdiction_level;

    #[Required]
    public float $percentage;

    #[Length(max: 5000)]
    public string $state;

    public TaxType2 $tax_type;
}
