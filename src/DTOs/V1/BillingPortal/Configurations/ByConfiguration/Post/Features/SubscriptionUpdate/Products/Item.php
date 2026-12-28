<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\Products;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\Products\Item\AdjustableQuantity;

final class Item extends DTO
{
    public AdjustableQuantity $adjustable_quantity;

    #[Required]
    public StringMap $prices;

    #[Required, Length(max: 5000)]
    public string $product;
}
