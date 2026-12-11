<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post;

/**
 * rendering_param
 *
 * The rendering-related settings that control how invoices render in customer-facing interfaces such as the PDF or hosted invoice page.
 */
final class ByInvoiceRenderingDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'template' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Enums\AmountTaxDisplayEnum $amount_tax_display;
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\Rendering\RenderingPdfDTO $pdf;
    public string $template {
        set {
            $this->assigning('template', $value);
            $this->template = $value;
        }
    }
    public int|\SDKGenerator\Runtime\Clear $template_version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount_tax_display' => is_string($value) ? $this->amount_tax_display = \StripeSDK\Enums\AmountTaxDisplayEnum::from($value) : parent::assignMember($name, $value),
            'template' => is_string($value) ? $this->template = $value : parent::assignMember($name, $value),
            'template_version' => $value === '' ? $this->template_version = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->template_version = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
