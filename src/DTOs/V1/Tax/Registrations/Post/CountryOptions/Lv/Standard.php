<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Lv;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PlaceOfSupplyScheme2;

final class Standard extends DTO
{
    #[Required]
    public PlaceOfSupplyScheme2 $place_of_supply_scheme;
}
