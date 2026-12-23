<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsEuStandardPlaceOfSupplyScheme;

final class TaxProductRegistrationsResourceCountryOptionsEuStandard extends DTO
{
    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsEuStandardPlaceOfSupplyScheme $place_of_supply_scheme;
}
