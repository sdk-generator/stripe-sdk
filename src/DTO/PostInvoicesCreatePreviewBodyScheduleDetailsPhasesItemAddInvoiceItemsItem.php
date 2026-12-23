<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemAddInvoiceItemsItemDiscounts, StringMap
};

final class PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemAddInvoiceItemsItem extends DTO
{
    public bool $discountable;

    public PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemAddInvoiceItemsItemPeriod $period;

    #[Length(max: 5000)]
    public string $price;

    public PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemAddInvoiceItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
