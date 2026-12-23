<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentLinksResourceOptionalItem extends DTO
{
    public ?PaymentLinksResourceOptionalItemAdjustableQuantity $adjustable_quantity;

    #[Required, Length(max: 5000)]
    public string $price;

    #[Required]
    public int $quantity;
}
