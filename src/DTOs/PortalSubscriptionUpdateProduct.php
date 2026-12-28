<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class PortalSubscriptionUpdateProduct extends DTO
{
    #[Required]
    public PortalSubscriptionUpdateProductAdjustableQuantity $adjustable_quantity;

    #[Required]
    public Strings $prices;

    #[Required, Length(max: 5000)]
    public string $product;
}
