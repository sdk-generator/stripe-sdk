<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptions;

final class FixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptions $currency_options;
}
