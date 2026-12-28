<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\SubscriptionItems\ByItem\Post\Discounts;
use \StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post\{CurrentTrial, PriceData};
use \StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post\BillingThresholds\Option1;
use \StripeSDK\Enums\PortalSubscriptionCancelProrationBehavior;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\PostPaymentBehavior;

final class Post extends DTO
{
    public string|Option1 $billing_thresholds;

    public CurrentTrial $current_trial;

    public Discounts|string $discounts;

    public StringMap $expand;

    public string|stdClass $metadata;

    public bool $off_session;

    public PostPaymentBehavior $payment_behavior;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;

    public int $proration_date;

    public int $quantity;

    public StringMap|string $tax_rates;
}
