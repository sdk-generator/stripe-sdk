<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsDefaultStandardPlaceOfSupplyScheme;

final class TaxProductRegistrationsResourceCountryOptionsDefaultStandard extends DTO
{
    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsDefaultStandardPlaceOfSupplyScheme $place_of_supply_scheme;
}
