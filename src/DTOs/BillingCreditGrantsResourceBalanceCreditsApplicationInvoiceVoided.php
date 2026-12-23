<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BillingCreditGrantsResourceBalanceCreditsApplicationInvoiceVoided extends DTO
{
    #[Required]
    public string|Invoice $invoice;

    #[Required, Length(max: 5000)]
    public string $invoice_line_item;
}
