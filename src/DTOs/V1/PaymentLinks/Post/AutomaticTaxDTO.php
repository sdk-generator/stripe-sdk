<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

/**
 * automatic_tax_params
 *
 * Configuration for automatic tax collection.
 */
final class AutomaticTaxDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    public bool $enabled;
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\AutomaticTax\TaxLiabilityDTO $liability;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
