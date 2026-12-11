<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post;

/**
 * line_item_params
 */
final class LineItemsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'id' => [
            'maxLength' => 5000,
        ],
        'price' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItemsItem\AdjustableQuantityDTO $adjustable_quantity;
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItemsItem\ItemsItemMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    public string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItemsItem\PriceDataDTO $price_data;
    public int $quantity;
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $tax_rates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'metadata' => $value === '' ? $this->metadata = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItemsItem\ItemsItemMetadataMap($value) : parent::assignMember($name, $value)),
            'price' => is_string($value) ? $this->price = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'tax_rates' => $value === '' ? $this->tax_rates = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->tax_rates = $list : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
