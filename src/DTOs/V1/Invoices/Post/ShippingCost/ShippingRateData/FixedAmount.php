<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post\ShippingCost\ShippingRateData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesBodyShippingCostShippingRateDataFixedAmountCurrencyOptions;

final class FixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public PostInvoicesBodyShippingCostShippingRateDataFixedAmountCurrencyOptions $currency_options;
}
