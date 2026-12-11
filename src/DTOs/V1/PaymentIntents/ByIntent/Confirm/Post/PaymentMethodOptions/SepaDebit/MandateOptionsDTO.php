<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SepaDebit;

/**
 * payment_method_options_mandate_options_param
 */
final class MandateOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'reference_prefix' => [
            'maxLength' => 12,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $reference_prefix {
        set {
            $this->assigning('reference_prefix', $value);
            $this->reference_prefix = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reference_prefix' => $value === '' ? $this->reference_prefix = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->reference_prefix = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
