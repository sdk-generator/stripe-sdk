<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * payment_method_options_param
 */
final class PaypalDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'reference' => [
            'maxLength' => 127,
        ],
        'risk_correlation_id' => [
            'maxLength' => 32,
        ],
    ];

    public \StripeSDK\Enums\OptionsPaypalDTOVariant1\CaptureMethodEnum $capture_method;
    public \StripeSDK\Enums\OptionsPaypalDTOVariant1\PreferredLocaleEnum $preferred_locale;
    public string $reference {
        set {
            $this->assigning('reference', $value);
            $this->reference = $value;
        }
    }
    public string $risk_correlation_id {
        set {
            $this->assigning('risk_correlation_id', $value);
            $this->risk_correlation_id = $value;
        }
    }
    public \StripeSDK\Enums\OptionsPaypalDTOVariant1\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\OptionsPaypalDTOVariant1\CaptureMethodEnum::from($value) : parent::assignMember($name, $value),
            'preferred_locale' => is_string($value) ? $this->preferred_locale = \StripeSDK\Enums\OptionsPaypalDTOVariant1\PreferredLocaleEnum::from($value) : parent::assignMember($name, $value),
            'reference' => is_string($value) ? $this->reference = $value : parent::assignMember($name, $value),
            'risk_correlation_id' => is_string($value) ? $this->risk_correlation_id = $value : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\OptionsPaypalDTOVariant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
