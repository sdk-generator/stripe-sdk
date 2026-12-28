<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Pl;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsEuStandardPlaceOfSupplyScheme;

final class Standard extends DTO
{
    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsEuStandardPlaceOfSupplyScheme $place_of_supply_scheme;
}
