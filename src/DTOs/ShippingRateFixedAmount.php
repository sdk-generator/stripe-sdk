<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ShippingRateFixedAmountCurrencyOptions;

final class ShippingRateFixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public ShippingRateFixedAmountCurrencyOptions $currency_options;
}
