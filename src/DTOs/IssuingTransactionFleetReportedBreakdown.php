<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingTransactionFleetReportedBreakdown extends DTO
{
    public ?IssuingTransactionFleetFuelPriceData $fuel;

    public ?IssuingTransactionFleetNonFuelPriceData $non_fuel;

    public ?IssuingTransactionFleetTaxData $tax;
}
