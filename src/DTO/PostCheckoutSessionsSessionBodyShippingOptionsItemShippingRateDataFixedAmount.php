<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptions;

final class PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataFixedAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptions $currency_options;
}
