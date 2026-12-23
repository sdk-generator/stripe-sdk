<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemItemsItemDiscounts, StringMap};

final class PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemItemsItem extends DTO
{
    public string|PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemItemsItemBillingThresholdsOption1 $billing_thresholds;

    public PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemItemsItemDiscounts|string $discounts;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $price;

    public PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
