<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

/**
 * invoice_creation_create_params
 *
 * Generate a post-purchase Invoice for one-time payments.
 */
final class InvoiceCreationDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    public bool $enabled;
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\InvoiceCreation\InvoiceDataDTO $invoice_data;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
