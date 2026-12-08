<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

/**
 * subscription_item_update_params
 */
final class DetailsItemsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'id' => [
            'maxLength' => 5000,
        ],
        'price' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\ItemsItem\BillingThresholdsDTO $billing_thresholds;
    public bool $clear_usage;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\ItemsItem\CurrentTrialDTO $current_trial;
    public bool $deleted;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\ItemsItem\ItemsItemDiscountsDTO $discounts;
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\ItemsItem\ItemsItemMetadataDTO $metadata;
    public string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\ItemsItem\PriceDataDTO $price_data;
    public int $quantity;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\ItemsItem\TaxRatesDTO $tax_rates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'clear_usage' => is_bool($value) ? $this->clear_usage = $value : parent::assignMember($name, $value),
            'deleted' => is_bool($value) ? $this->deleted = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'price' => is_string($value) ? $this->price = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
