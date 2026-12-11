<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * AppServiceResourceInstallContentSecurityPolicy
 */
final class AppServiceResourceInstallContentSecurityPolicy extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'connect_src',
        'image_src',
    ];

    /**
     * The URLs that the app can make network requests to.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $connect_src;
    /**
     * The URLs that the app can load images from.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $image_src;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'connect_src' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->connect_src = $list : parent::assignMember($name, $value),
            'image_src' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->image_src = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
