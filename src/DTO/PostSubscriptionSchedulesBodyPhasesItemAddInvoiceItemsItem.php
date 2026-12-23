<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItemDiscounts, StringMap};

final class PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItem extends DTO
{
    public bool $discountable;

    public PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItemDiscounts $discounts;

    public StringMap $metadata;

    public PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItemPeriod $period;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItemPriceData $price_data;

    public int $quantity;

    public StringMap|string $tax_rates;
}
