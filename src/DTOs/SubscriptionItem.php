<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{StringMap, SubscriptionItemDiscounts, SubscriptionItemTaxRates};

final class SubscriptionItem extends DTO
{
    public int $billed_until;

    public ?SubscriptionItemBillingThresholds $billing_thresholds;

    #[Required]
    public int $created;

    #[Required]
    public int $current_period_end;

    #[Required]
    public int $current_period_start;

    public ?SubscriptionsTrialsResourceCurrentTrial $current_trial;

    #[Required]
    public SubscriptionItemDiscounts $discounts;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'subscription_item';

    #[Required]
    public Price $price;

    public int $quantity;

    #[Required, Length(max: 5000)]
    public string $subscription;

    public ?SubscriptionItemTaxRates $tax_rates;
}
