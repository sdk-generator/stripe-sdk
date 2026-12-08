<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

/**
 * default
 */
final class OptionsOmDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Om\OmStandardDTO $standard;
    public \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Om\OmTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Om\OmTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
