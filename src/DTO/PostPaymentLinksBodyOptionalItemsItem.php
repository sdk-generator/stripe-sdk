<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksBodyOptionalItemsItem extends DTO
{
    public PostPaymentLinksBodyOptionalItemsItemAdjustableQuantity $adjustable_quantity;

    #[Required, Length(max: 5000)]
    public string $price;

    #[Required]
    public int $quantity;
}
