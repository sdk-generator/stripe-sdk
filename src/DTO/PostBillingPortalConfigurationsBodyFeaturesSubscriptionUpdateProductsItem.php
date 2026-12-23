<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateProductsItem extends DTO
{
    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateProductsItemAdjustableQuantity $adjustable_quantity;

    #[Required]
    public StringMap $prices;

    #[Required, Length(max: 5000)]
    public string $product;
}
