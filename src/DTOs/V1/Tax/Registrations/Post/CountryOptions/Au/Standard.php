<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Au;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Au\StandardPlaceOfSupplyScheme;

final class Standard extends DTO
{
    public StandardPlaceOfSupplyScheme $place_of_supply_scheme;
}
