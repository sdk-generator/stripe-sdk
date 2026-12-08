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

    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\BillingThresholdsDTO $billing_thresholds;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\CurrentTrialDTO $current_trial;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\ItemsItemDiscountsDTO $discounts;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\ItemsItemMetadataMap $metadata;
    public string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\PriceDataDTO $price_data;
    public int $quantity;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\ItemsItem\TaxRatesDTO $tax_rates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'price' => is_string($value) ? $this->price = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
