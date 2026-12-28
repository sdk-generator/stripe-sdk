<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionOptionalItem extends DTO
{
    public ?PaymentPagesCheckoutSessionOptionalItemAdjustableQuantity $adjustable_quantity;

    #[Required, Length(max: 5000)]
    public string $price;

    #[Required]
    public int $quantity;
}
