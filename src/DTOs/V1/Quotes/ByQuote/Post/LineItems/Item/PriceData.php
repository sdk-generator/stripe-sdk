<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote\Post\LineItems\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\LineItems\Item\PriceData\Recurring;
use \StripeSDK\Enums\V1\Quotes\ByQuote\Post\LineItems\Item\PriceDataTaxBehavior;

final class PriceData extends DTO
{
    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $product;

    public Recurring $recurring;

    public PriceDataTaxBehavior $tax_behavior;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
