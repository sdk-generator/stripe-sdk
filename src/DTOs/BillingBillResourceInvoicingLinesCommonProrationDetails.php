<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingBillResourceInvoicingLinesCommonProrationDetails extends DTO
{
    public ?BillingBillResourceInvoicingLinesCommonCreditedItems $credited_items;
}
