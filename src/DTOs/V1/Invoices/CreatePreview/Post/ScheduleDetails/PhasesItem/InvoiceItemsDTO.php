<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem;

/**
 * add_invoice_item_entry
 */
final class InvoiceItemsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'price' => [
            'maxLength' => 5000,
        ],
    ];

    public bool $discountable;
    public \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\ItemsItemDiscountsArray $discounts;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\ItemsItemMetadataMap $metadata;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\ItemsItemPeriodDTO $period;
    public string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\PriceDataDTO $price_data;
    public int $quantity;
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $tax_rates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountable' => is_bool($value) ? $this->discountable = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\ItemsItemMetadataMap($value) : parent::assignMember($name, $value),
            'price' => is_string($value) ? $this->price = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'tax_rates' => $value === '' ? $this->tax_rates = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->tax_rates = $list : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
