<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\PaymentElement;

/**
 * payment_element_param
 */
final class PaymentElementDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    public bool $enabled;
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\PaymentElement\ElementFeaturesDTO $features;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
