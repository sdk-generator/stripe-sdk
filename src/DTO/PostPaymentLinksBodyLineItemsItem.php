<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksBodyLineItemsItem extends DTO
{
    public PostPaymentLinksBodyLineItemsItemAdjustableQuantity $adjustable_quantity;

    #[Length(max: 5000)]
    public string $price;

    public PostPaymentLinksBodyLineItemsItemPriceData $price_data;

    #[Required]
    public int $quantity;
}
