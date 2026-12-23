<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxabilityReason2;

final class PostInvoicesInvoiceAddLinesBodyLinesItemTaxAmountsItem extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public PostInvoicesInvoiceAddLinesBodyLinesItemTaxAmountsItemTaxRateData $tax_rate_data;

    public TaxabilityReason2 $taxability_reason;

    #[Required]
    public int $taxable_amount;
}
