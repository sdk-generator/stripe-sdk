<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation;

/**
 * invoice_data_params
 */
final class InvoiceDataDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 1500,
        ],
        'footer' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\TaxIdsDTO $account_tax_ids;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\CustomFieldsDTO $custom_fields;
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public string $footer {
        set {
            $this->assigning('footer', $value);
            $this->footer = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\DataIssuerDTO $issuer;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\DataMetadataMap $metadata;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData\RenderingOptionsDTO $rendering_options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'footer' => is_string($value) ? $this->footer = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
