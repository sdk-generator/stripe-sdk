<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsKonbiniDTO7Variant1;

/**
 * payment_method_options_param
 */
final class DTO7Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\OptionsKonbiniDTO7Variant1\ConfirmationNumberDTO $confirmation_number;
    public \StripeSDK\DTOs\OptionsKonbiniDTO7Variant1\AfterDaysDTO $expires_after_days;
    public \StripeSDK\DTOs\OptionsKonbiniDTO7Variant1\ExpiresAtDTO $expires_at;
    public \StripeSDK\DTOs\OptionsKonbiniDTO7Variant1\ProductDescriptionDTO $product_description;
    public \StripeSDK\Enums\OptionsKonbiniDTO7Variant1\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\OptionsKonbiniDTO7Variant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
