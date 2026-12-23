<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSubscriptionItemsItemBodyDiscounts, StringMap};
use \StripeSDK\Enums\{PaymentBehavior2, ProrationBehavior};

final class PostSubscriptionItemsItemBody extends DTO
{
    public string|PostSubscriptionItemsItemBodyBillingThresholdsOption1 $billing_thresholds;

    public PostSubscriptionItemsItemBodyCurrentTrial $current_trial;

    public PostSubscriptionItemsItemBodyDiscounts|string $discounts;

    public StringMap $expand;

    public string|stdClass $metadata;

    public bool $off_session;

    public PaymentBehavior2 $payment_behavior;

    #[Length(max: 5000)]
    public string $price;

    public PostSubscriptionItemsItemBodyPriceData $price_data;

    public ProrationBehavior $proration_behavior;

    public int $proration_date;

    public int $quantity;

    public StringMap|string $tax_rates;
}
