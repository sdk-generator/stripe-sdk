<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItems\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItems\Item\PriceData\{ProductData, Recurring};
use \StripeSDK\Enums\V1\Checkout\Sessions\BySession\Post\LineItems\Item\PriceDataTaxBehavior;

final class PriceData extends DTO
{
    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $product;

    public ProductData $product_data;

    public Recurring $recurring;

    public PriceDataTaxBehavior $tax_behavior;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
