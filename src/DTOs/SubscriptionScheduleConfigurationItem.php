<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{StackableDiscountWithDiscountSettingsArray, StringMap, TaxRateArray};

final class SubscriptionScheduleConfigurationItem extends DTO
{
    public ?SubscriptionItemBillingThresholds $billing_thresholds;

    #[Required]
    public StackableDiscountWithDiscountSettingsArray $discounts;

    public ?StringMap $metadata;

    #[Discriminator('deleted', ['true' => DeletedPrice::class], whenMissing: Price::class), Required]
    public string|Price|DeletedPrice $price;

    public int $quantity;

    public ?TaxRateArray $tax_rates;
}
