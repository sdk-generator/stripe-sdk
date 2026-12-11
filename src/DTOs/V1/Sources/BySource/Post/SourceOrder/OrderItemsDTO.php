<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post\SourceOrder;

/**
 * order_item_specs
 */
final class OrderItemsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 1000,
        ],
        'parent' => [
            'maxLength' => 5000,
        ],
        'type' => [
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
    public string $parent {
        set {
            $this->assigning('parent', $value);
            $this->parent = $value;
        }
    }
    public int $quantity;
    public \StripeSDK\Enums\Type\OrderItemsEnum $type {
        set {
            $this->assigning('type', $value);
            $this->type = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'parent' => is_string($value) ? $this->parent = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\OrderItemsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
