<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionDiscount extends DTO
{
    public string|Coupon|null $coupon;

    public string|PromotionCode|null $promotion_code;
}
