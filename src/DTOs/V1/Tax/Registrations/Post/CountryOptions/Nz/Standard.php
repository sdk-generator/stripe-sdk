<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Nz;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Nz\StandardPlaceOfSupplyScheme;

final class Standard extends DTO
{
    public StandardPlaceOfSupplyScheme $place_of_supply_scheme;
}
