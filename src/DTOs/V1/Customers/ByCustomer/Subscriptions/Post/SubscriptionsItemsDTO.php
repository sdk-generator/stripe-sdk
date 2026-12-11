<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post;

/**
 * subscription_item_create_params
 */
final class SubscriptionsItemsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'price' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\BillingThresholdsDTO|\SDKGenerator\Runtime\Clear $billing_thresholds;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\CurrentTrialDTO $current_trial;
    public \StripeSDK\Collections\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\ItemsItemDiscountsArray|\SDKGenerator\Runtime\Clear $discounts;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\ItemsItemMetadataMap $metadata;
    public string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\PriceDataDTO $price_data;
    public int $quantity;
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $tax_rates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\ItemsItemMetadataMap($value) : parent::assignMember($name, $value),
            'price' => is_string($value) ? $this->price = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'tax_rates' => $value === '' ? $this->tax_rates = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->tax_rates = $list : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
