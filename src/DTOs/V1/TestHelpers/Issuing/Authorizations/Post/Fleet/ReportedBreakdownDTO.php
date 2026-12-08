<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\Fleet;

/**
 * fleet_reported_breakdown_specs
 */
final class ReportedBreakdownDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\Fleet\ReportedBreakdown\BreakdownFuelDTO $fuel;
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\Fleet\ReportedBreakdown\NonFuelDTO $non_fuel;
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\Fleet\ReportedBreakdown\BreakdownTaxDTO $tax;
}
