<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataFixedAmountCurrencyOptions;

final class PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataFixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataFixedAmountCurrencyOptions $currency_options;
}
