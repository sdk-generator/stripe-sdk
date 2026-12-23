<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PlaceOfSupplyScheme2;

final class TaxProductRegistrationsResourceCountryOptionsEuStandard extends DTO
{
    #[Required]
    public PlaceOfSupplyScheme2 $place_of_supply_scheme;
}
