<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsBillieDTO5Variant1;

/**
 * payment_method_options_param
 */
final class DTO5Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'reference' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Enums\OptionsBillieDTO5Variant1\CaptureMethodEnum $capture_method;
    public \StripeSDK\DTOs\OptionsBillieDTO5Variant1\CompanyDetailsDTO $company_details;
    public string $reference {
        set {
            $this->assigning('reference', $value);
            $this->reference = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\OptionsBillieDTO5Variant1\CaptureMethodEnum::from($value) : parent::assignMember($name, $value),
            'reference' => is_string($value) ? $this->reference = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
