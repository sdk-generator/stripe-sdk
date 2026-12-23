<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsFleetReportedBreakdown extends DTO
{
    public PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsFleetReportedBreakdownFuel $fuel;

    public PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsFleetReportedBreakdownNonFuel $non_fuel;

    public PostTestHelpersIssuingTransactionsCreateUnlinkedRefundBodyPurchaseDetailsFleetReportedBreakdownTax $tax;
}
