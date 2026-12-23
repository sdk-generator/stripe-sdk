<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\ShippingOptions\Item\ShippingRateData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptions;

final class FixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptions $currency_options;
}
