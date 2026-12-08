<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

/**
 * canada
 */
final class OptionsCaDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Ca\ProvinceStandardDTO $province_standard;
    public \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Ca\CaTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Ca\CaTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
