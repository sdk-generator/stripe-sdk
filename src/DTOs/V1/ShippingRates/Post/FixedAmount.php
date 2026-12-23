<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostShippingRatesBodyFixedAmountCurrencyOptions;

final class FixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public PostShippingRatesBodyFixedAmountCurrencyOptions $currency_options;
}
