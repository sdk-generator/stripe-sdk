<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - coupon.Object
 * - deleted_coupon.Object
 * - discount_source.Type
 * - promotion_codes_resource_promotion.Type
 * - V1.PromotionCodes.Post.Promotion.Type
 */
enum CouponEnum: string
{
    case Coupon = 'coupon';
}
