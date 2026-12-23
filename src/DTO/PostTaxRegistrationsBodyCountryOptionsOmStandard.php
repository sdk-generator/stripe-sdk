<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PlaceOfSupplyScheme;

final class PostTaxRegistrationsBodyCountryOptionsOmStandard extends DTO
{
    public PlaceOfSupplyScheme $place_of_supply_scheme;
}
