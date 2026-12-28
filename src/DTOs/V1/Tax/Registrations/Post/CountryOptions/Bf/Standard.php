<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Bf;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsDefaultStandardPlaceOfSupplyScheme;

final class Standard extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsDefaultStandardPlaceOfSupplyScheme $place_of_supply_scheme;
}
