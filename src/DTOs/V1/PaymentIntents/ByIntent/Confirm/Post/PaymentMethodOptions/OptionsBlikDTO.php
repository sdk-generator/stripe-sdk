<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * payment_intent_payment_method_options_param
 */
final class OptionsBlikDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'code' => [
            'maxLength' => 5000,
        ],
    ];

    public string $code {
        set {
            $this->assigning('code', $value);
            $this->code = $value;
        }
    }
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Blik\MandateOptionsDTO $mandate_options;
    public \StripeSDK\Enums\SetupFutureUsage\OptionsBlikEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\OptionsBlikEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
