<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\TokensCardDTOVariant1;

/**
 * networks_param_specs
 */
final class TokensCardDTOVariant1NetworksDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Preferred\Variant1NetworksEnum $preferred;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'preferred' => is_string($value) ? $this->preferred = \StripeSDK\Enums\Preferred\Variant1NetworksEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
