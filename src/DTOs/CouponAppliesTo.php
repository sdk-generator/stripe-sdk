<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * AppliesTo
 */
final class CouponAppliesTo extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'products',
    ];

    /**
     * A list of product IDs this coupon applies to
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $products;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'products' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->products = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
