<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\ShippingRates\ByShippingRateToken\Post\FixedAmount\CurrencyOptions;

final class FixedAmount extends DTO
{
    public CurrencyOptions $currency_options;
}
