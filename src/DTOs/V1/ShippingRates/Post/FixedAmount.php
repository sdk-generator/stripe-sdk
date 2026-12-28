<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\ShippingRates\Post\FixedAmount\CurrencyOptions;

final class FixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public CurrencyOptions $currency_options;
}
