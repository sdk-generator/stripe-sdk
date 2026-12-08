<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsBillieDTO3Variant1;

/**
 * invoice_payment_method_options_param
 */
final class DTO3Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'reference' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\OptionsBillieDTO3Variant1\CompanyDetailsDTO $company_details;
    public string $reference {
        set {
            $this->assigning('reference', $value);
            $this->reference = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reference' => is_string($value) ? $this->reference = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
