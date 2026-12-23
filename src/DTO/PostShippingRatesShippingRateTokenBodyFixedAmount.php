<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostShippingRatesShippingRateTokenBodyFixedAmountCurrencyOptions;

final class PostShippingRatesShippingRateTokenBodyFixedAmount extends DTO
{
    public PostShippingRatesShippingRateTokenBodyFixedAmountCurrencyOptions $currency_options;
}
