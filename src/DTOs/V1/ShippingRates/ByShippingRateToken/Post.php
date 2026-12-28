<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post\FixedAmount;
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class Post extends DTO
{
    public bool $active;

    public StringMap $expand;

    public FixedAmount $fixed_amount;

    public string|stdClass $metadata;

    public CurrencyOptionTaxBehavior $tax_behavior;
}
