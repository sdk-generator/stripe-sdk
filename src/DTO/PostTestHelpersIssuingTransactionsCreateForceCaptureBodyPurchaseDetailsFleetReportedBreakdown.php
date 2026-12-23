<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFleetReportedBreakdown extends DTO
{
    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFleetReportedBreakdownFuel $fuel;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFleetReportedBreakdownNonFuel $non_fuel;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFleetReportedBreakdownTax $tax;
}
