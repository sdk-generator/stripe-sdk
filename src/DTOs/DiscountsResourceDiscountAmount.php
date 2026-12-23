<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class DiscountsResourceDiscountAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Discriminator('deleted', ['true' => DeletedDiscount::class], whenMissing: Discount::class), Required]
    public string|Discount|DeletedDiscount $discount;
}
