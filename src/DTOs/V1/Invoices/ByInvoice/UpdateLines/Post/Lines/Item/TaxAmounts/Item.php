<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item\TaxAmounts;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item\TaxAmounts\Item\TaxRateData;
use \StripeSDK\Enums\TaxabilityReason2;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public TaxRateData $tax_rate_data;

    public TaxabilityReason2 $taxability_reason;

    #[Required]
    public int $taxable_amount;
}
