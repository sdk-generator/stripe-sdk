<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class BillingBillResourceInvoicingLinesCommonCreditedItems extends DTO
{
    #[Required, Length(max: 5000)]
    public string $invoice;

    #[Required]
    public Strings $invoice_line_items;
}
