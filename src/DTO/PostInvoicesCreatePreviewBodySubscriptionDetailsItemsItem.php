<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItemDiscounts, StringMap};

final class PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItem extends DTO
{
    public string|PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItemBillingThresholdsOption1 $billing_thresholds;

    public bool $clear_usage;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItemCurrentTrial $current_trial;

    public bool $deleted;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $id;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
