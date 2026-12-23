<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyLineItemsItem extends DTO
{
    public PostPaymentLinksPaymentLinkBodyLineItemsItemAdjustableQuantity $adjustable_quantity;

    #[Required, Length(max: 5000)]
    public string $id;

    public int $quantity;
}
