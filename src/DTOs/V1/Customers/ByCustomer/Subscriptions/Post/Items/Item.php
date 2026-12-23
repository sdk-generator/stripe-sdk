<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\Items;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCustomersCustomerSubscriptionsBodyItemsItemDiscounts, StringMap};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\Items\Item\{CurrentTrial, PriceData};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\Items\Item\BillingThresholds\Option1;

final class Item extends DTO
{
    public string|Option1 $billing_thresholds;

    public CurrentTrial $current_trial;

    public PostCustomersCustomerSubscriptionsBodyItemsItemDiscounts|string $discounts;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
