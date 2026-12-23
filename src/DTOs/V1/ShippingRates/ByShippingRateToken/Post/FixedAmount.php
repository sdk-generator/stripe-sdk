<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostShippingRatesShippingRateTokenBodyFixedAmountCurrencyOptions;

final class FixedAmount extends DTO
{
    public PostShippingRatesShippingRateTokenBodyFixedAmountCurrencyOptions $currency_options;
}
