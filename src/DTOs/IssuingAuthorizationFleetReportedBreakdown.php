<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingAuthorizationFleetReportedBreakdown extends DTO
{
    public ?IssuingAuthorizationFleetFuelPriceData $fuel;

    public ?IssuingAuthorizationFleetNonFuelPriceData $non_fuel;

    public ?IssuingAuthorizationFleetTaxData $tax;
}
