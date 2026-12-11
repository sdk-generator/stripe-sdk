<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\Hooks\Inputs;

/**
 * async_workflows_inputs_tax_param
 */
final class InputsTaxDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'calculation',
    ];

    protected const array VALIDATION = [
        'calculation' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $calculation {
        set {
            $this->assigning('calculation', $value);
            $this->calculation = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'calculation' => $value === '' ? $this->calculation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->calculation = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
