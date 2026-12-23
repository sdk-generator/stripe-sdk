<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionItemsBodyDiscounts, StringMap};
use \StripeSDK\Enums\{PaymentBehavior2, ProrationBehavior};

final class PostSubscriptionItemsBody extends DTO
{
    public string|PostSubscriptionItemsBodyBillingThresholdsOption1 $billing_thresholds;

    public PostSubscriptionItemsBodyCurrentTrial $current_trial;

    public PostSubscriptionItemsBodyDiscounts|string $discounts;

    public StringMap $expand;

    public StringMap $metadata;

    public PaymentBehavior2 $payment_behavior;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionItemsBodyPriceData $price_data;

    public ProrationBehavior $proration_behavior;

    public int $proration_date;

    public int $quantity;

    #[Required, Length(max: 5000)]
    public string $subscription;

    public StringMap|string $tax_rates;
}
