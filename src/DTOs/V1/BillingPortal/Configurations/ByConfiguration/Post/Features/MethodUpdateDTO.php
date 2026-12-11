<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features;

/**
 * payment_method_update_param
 */
final class MethodUpdateDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    protected const array VALIDATION = [
        'payment_method_configuration' => [
            'maxLength' => 5000,
        ],
    ];

    public bool $enabled;
    public string|\SDKGenerator\Runtime\Clear $payment_method_configuration {
        set {
            $this->assigning('payment_method_configuration', $value);
            $this->payment_method_configuration = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            'payment_method_configuration' => $value === '' ? $this->payment_method_configuration = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->payment_method_configuration = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
