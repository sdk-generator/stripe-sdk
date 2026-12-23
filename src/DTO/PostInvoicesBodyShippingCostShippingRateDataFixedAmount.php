<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesBodyShippingCostShippingRateDataFixedAmountCurrencyOptions;

final class PostInvoicesBodyShippingCostShippingRateDataFixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public PostInvoicesBodyShippingCostShippingRateDataFixedAmountCurrencyOptions $currency_options;
}
