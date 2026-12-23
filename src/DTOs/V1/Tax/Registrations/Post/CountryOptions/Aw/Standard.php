<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Aw;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Aw\StandardPlaceOfSupplyScheme;

final class Standard extends DTO
{
    public StandardPlaceOfSupplyScheme $place_of_supply_scheme;
}
