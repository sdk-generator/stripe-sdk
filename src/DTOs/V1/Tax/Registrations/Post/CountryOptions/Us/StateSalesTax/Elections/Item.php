<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\StateSalesTax\Elections;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElectionType;

final class Item extends DTO
{
    #[Length(max: 5000)]
    public string $jurisdiction;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElectionType $type;
}
