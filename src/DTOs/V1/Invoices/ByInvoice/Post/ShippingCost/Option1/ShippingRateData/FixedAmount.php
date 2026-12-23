<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1\ShippingRateData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataFixedAmountCurrencyOptions;

final class FixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataFixedAmountCurrencyOptions $currency_options;
}
