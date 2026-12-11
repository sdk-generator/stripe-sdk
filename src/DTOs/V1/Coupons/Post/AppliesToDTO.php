<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Coupons\Post;

/**
 * applies_to_params
 *
 * A hash containing directions for what this Coupon will apply discounts to.
 */
final class AppliesToDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\StringMaxLength5000Array $products;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'products' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->products = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
