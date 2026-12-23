<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItemsItemDiscounts, StringMap};

final class PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItemsItem extends DTO
{
    public bool $discountable;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItemsItemPeriod $period;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
