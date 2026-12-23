<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    StringMap, SubscriptionScheduleAddInvoiceItemDiscounts, SubscriptionScheduleAddInvoiceItemTaxRates
};

final class SubscriptionScheduleAddInvoiceItem extends DTO
{
    public ?bool $discountable;

    #[Required]
    public SubscriptionScheduleAddInvoiceItemDiscounts $discounts;

    public ?StringMap $metadata;

    #[Required]
    public SubscriptionScheduleAddInvoiceItemPeriod $period;

    #[Discriminator('deleted', ['true' => DeletedPrice::class], whenMissing: Price::class), Required]
    public string|Price|DeletedPrice $price;

    public ?int $quantity;

    public ?SubscriptionScheduleAddInvoiceItemTaxRates $tax_rates;
}
