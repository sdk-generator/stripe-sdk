<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation;

/**
 * invoice_settings_params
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

    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $account_tax_ids;
    public \StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\CustomFieldsArray|\SDKGenerator\Runtime\Clear $custom_fields;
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
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\DataIssuerDTO $issuer;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\DataMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\RenderingOptionsDTO|\SDKGenerator\Runtime\Clear $rendering_options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'account_tax_ids' => $value === '' ? $this->account_tax_ids = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->account_tax_ids = $list : parent::assignMember($name, $value)),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'footer' => is_string($value) ? $this->footer = $value : parent::assignMember($name, $value),
            'metadata' => $value === '' ? $this->metadata = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData\DataMetadataMap($value) : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
