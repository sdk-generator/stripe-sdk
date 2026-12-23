<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Be;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Be\StandardPlaceOfSupplyScheme;

final class Standard extends DTO
{
    #[Required]
    public StandardPlaceOfSupplyScheme $place_of_supply_scheme;
}
