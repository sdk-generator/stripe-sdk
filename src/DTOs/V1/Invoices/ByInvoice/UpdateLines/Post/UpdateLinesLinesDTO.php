<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post;

/**
 * lines_data_param
 */
final class UpdateLinesLinesDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
        'id' => [
            'maxLength' => 5000,
        ],
    ];

    public int $amount;
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public bool $discountable;
    public \StripeSDK\Collections\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem\LinesItemDiscountsArray|\SDKGenerator\Runtime\Clear $discounts;
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem\LinesItemMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem\LinesItemPeriodDTO $period;
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem\PriceDataDTO $price_data;
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem\LinesItemPricingDTO $pricing;
    public int $quantity;
    /**
     * Format: decimal
     */
    public string $quantity_decimal;
    public \StripeSDK\Collections\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem\TaxAmountsArray|\SDKGenerator\Runtime\Clear $tax_amounts;
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $tax_rates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'discountable' => is_bool($value) ? $this->discountable = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'metadata' => $value === '' ? $this->metadata = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\LinesItem\LinesItemMetadataMap($value) : parent::assignMember($name, $value)),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'quantity_decimal' => is_string($value) ? $this->quantity_decimal = $value : parent::assignMember($name, $value),
            'tax_rates' => $value === '' ? $this->tax_rates = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->tax_rates = $list : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
