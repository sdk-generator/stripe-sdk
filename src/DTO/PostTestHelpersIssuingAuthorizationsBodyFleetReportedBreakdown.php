<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingAuthorizationsBodyFleetReportedBreakdown extends DTO
{
    public PostTestHelpersIssuingAuthorizationsBodyFleetReportedBreakdownFuel $fuel;

    public PostTestHelpersIssuingAuthorizationsBodyFleetReportedBreakdownNonFuel $non_fuel;

    public PostTestHelpersIssuingAuthorizationsBodyFleetReportedBreakdownTax $tax;
}
