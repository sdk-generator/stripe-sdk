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
    public \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\ItemsItemDiscountsCollection $discounts;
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
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\AddInvoiceItemsItem\TaxRatesDTO $tax_rates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountable' => is_bool($value) ? $this->discountable = $value : parent::assignMember($name, $value),
            'price' => is_string($value) ? $this->price = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
