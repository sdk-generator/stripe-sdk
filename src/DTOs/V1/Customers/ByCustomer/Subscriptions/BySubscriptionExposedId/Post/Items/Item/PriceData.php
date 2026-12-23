<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\Items\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\Items\Item\PriceData\Recurring;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\Items\Item\PriceDataTaxBehavior;

final class PriceData extends DTO
{
    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $product;

    #[Required]
    public Recurring $recurring;

    public PriceDataTaxBehavior $tax_behavior;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
