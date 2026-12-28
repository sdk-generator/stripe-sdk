<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\FixedAmount\CurrencyOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    public CurrencyOptionTaxBehavior $tax_behavior;
}
