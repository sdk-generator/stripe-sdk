<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * payment_method_options_param
 */
final class OptionsP24DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\SetupFutureUsage\AffirmPaymentMethodOptionsEnum $setup_future_usage;
    public bool $tos_shown_and_accepted;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\AffirmPaymentMethodOptionsEnum::from($value) : parent::assignMember($name, $value),
            'tos_shown_and_accepted' => is_bool($value) ? $this->tos_shown_and_accepted = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
