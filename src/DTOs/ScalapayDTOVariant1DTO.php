<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * payment_method_options_param
 */
final class ScalapayDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\OptionsScalapayDTOVariant1\CaptureMethodEnum $capture_method;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\OptionsScalapayDTOVariant1\CaptureMethodEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
