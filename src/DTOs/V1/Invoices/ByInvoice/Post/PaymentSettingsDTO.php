<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post;

/**
 * payment_settings
 *
 * Configuration settings for the PaymentIntent that is generated when the invoice is finalized.
 */
final class PaymentSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'default_mandate' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $default_mandate {
        set {
            $this->assigning('default_mandate', $value);
            $this->default_mandate = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\MethodOptionsDTO $payment_method_options;
    public \StripeSDK\Collections\PaymentMethodTypes\PaymentSettingsEnumArray|\SDKGenerator\Runtime\Clear $payment_method_types;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default_mandate' => $value === '' ? $this->default_mandate = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->default_mandate = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
