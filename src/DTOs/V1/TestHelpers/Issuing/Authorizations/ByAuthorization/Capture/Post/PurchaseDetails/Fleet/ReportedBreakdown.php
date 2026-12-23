<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\ReportedBreakdown\{
    Fuel, NonFuel, Tax
};

final class ReportedBreakdown extends DTO
{
    public Fuel $fuel;

    public NonFuel $non_fuel;

    public Tax $tax;
}
