<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Gb;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PlaceOfSupplyScheme;

final class Standard extends DTO
{
    public PlaceOfSupplyScheme $place_of_supply_scheme;
}
