<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Items;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItemDiscounts, StringMap};
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Items\Item\{CurrentTrial, PriceData};
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Items\Item\BillingThresholds\Option1;

final class Item extends DTO
{
    public string|Option1 $billing_thresholds;

    public bool $clear_usage;

    public CurrentTrial $current_trial;

    public bool $deleted;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $id;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
