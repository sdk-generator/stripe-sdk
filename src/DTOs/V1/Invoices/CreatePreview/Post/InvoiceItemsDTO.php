<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post;

/**
 * invoice_item_preview_params
 */
final class InvoiceItemsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
        'invoiceitem' => [
            'maxLength' => 5000,
        ],
        'price' => [
            'maxLength' => 5000,
        ],
    ];

    public int $amount;
    /**
     * Format: currency
     */
    public string $currency;
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public bool $discountable;
    public \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\InvoiceItemsItem\ItemsItemDiscountsArray|\SDKGenerator\Runtime\Clear $discounts;
    public string $invoiceitem {
        set {
            $this->assigning('invoiceitem', $value);
            $this->invoiceitem = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItemsItem\ItemsItemMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItemsItem\ItemsItemPeriodDTO $period;
    public string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItemsItem\PriceDataDTO $price_data;
    public int $quantity;
    /**
     * Format: decimal
     */
    public string $quantity_decimal;
    public \StripeSDK\Enums\TaxBehavior\CurrencyOptionEnum $tax_behavior;
    public string|\SDKGenerator\Runtime\Clear $tax_code;
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $tax_rates;
    public int $unit_amount;
    /**
     * Format: decimal
     */
    public string $unit_amount_decimal;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'discountable' => is_bool($value) ? $this->discountable = $value : parent::assignMember($name, $value),
            'invoiceitem' => is_string($value) ? $this->invoiceitem = $value : parent::assignMember($name, $value),
            'metadata' => $value === '' ? $this->metadata = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItemsItem\ItemsItemMetadataMap($value) : parent::assignMember($name, $value)),
            'price' => is_string($value) ? $this->price = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'quantity_decimal' => is_string($value) ? $this->quantity_decimal = $value : parent::assignMember($name, $value),
            'tax_behavior' => is_string($value) ? $this->tax_behavior = \StripeSDK\Enums\TaxBehavior\CurrencyOptionEnum::from($value) : parent::assignMember($name, $value),
            'tax_code' => $value === '' ? $this->tax_code = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->tax_code = $value : parent::assignMember($name, $value)),
            'tax_rates' => $value === '' ? $this->tax_rates = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->tax_rates = $list : parent::assignMember($name, $value)),
            'unit_amount' => is_int($value) ? $this->unit_amount = $value : parent::assignMember($name, $value),
            'unit_amount_decimal' => is_string($value) ? $this->unit_amount_decimal = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
