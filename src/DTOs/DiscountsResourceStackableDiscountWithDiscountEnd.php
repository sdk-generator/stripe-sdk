<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DiscountsResourceStackableDiscountWithDiscountEnd extends DTO
{
    public string|Coupon|null $coupon;

    public string|Discount|null $discount;

    public string|PromotionCode|null $promotion_code;
}
