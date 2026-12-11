<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

/**
 * BillingBillResourceInvoicingLinesCommonCreditedItems
 */
final class BillResourceInvoicingLinesCommonCreditedItems extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'invoice',
        'invoice_line_items',
    ];

    protected const array VALIDATION = [
        'invoice' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Invoice containing the credited invoice line items
     */
    public string $invoice {
        set {
            $this->assigning('invoice', $value);
            $this->invoice = $value;
        }
    }
    /**
     * Credited invoice line items
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $invoice_line_items;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'invoice' => is_string($value) ? $this->invoice = $value : parent::assignMember($name, $value),
            'invoice_line_items' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->invoice_line_items = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
