<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * payment_method_options_param
 */
final class MultibancoDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\OptionsMultibancoDTOVariant1\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\OptionsMultibancoDTOVariant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
