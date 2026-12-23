<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LineItemsDiscountAmount extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public Discount $discount;
}
