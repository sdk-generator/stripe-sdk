<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsSwishDTO2Variant1;

/**
 * payment_intent_payment_method_options_param
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\OptionsSwishDTO2Variant1\OptionsSwishDTO2Variant1ReferenceDTO $reference;
    public \StripeSDK\Enums\OptionsSwishDTO2Variant1\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\OptionsSwishDTO2Variant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
