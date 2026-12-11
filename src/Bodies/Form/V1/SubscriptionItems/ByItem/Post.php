<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\SubscriptionItems\ByItem;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'billing_thresholds' => 'nested',
        'current_trial' => 'nested',
        'discounts' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
        'price_data' => 'nested',
        'tax_rates' => 'nested',
    ];

    protected const array VALIDATION = [
        'price' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Define thresholds at which an invoice will be sent, and the subscription advanced to a new billing period. Pass an empty string to remove previously-defined thresholds.
     */
    public \StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post\BillingThresholdsDTO|\SDKGenerator\Runtime\Clear $billing_thresholds;
    /**
     * The trial offer to apply to this subscription item.
     */
    public \StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post\CurrentTrialDTO $current_trial;
    /**
     * The coupons to redeem into discounts for the subscription item.
     */
    public \StripeSDK\Collections\V1\SubscriptionItems\ByItem\Post\ByItemDiscountsArray|\SDKGenerator\Runtime\Clear $discounts;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post\ByItemMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * Indicates if a customer is on or off-session while an invoice payment is attempted. Defaults to `false` (on-session).
     */
    public bool $off_session;
    /**
     * Controls how Stripe handles payment when a subscription update requires payment and `collection_method=charge_automatically`.
     */
    public \StripeSDK\Enums\PaymentBehavior\CustomerSubscriptionsEnum $payment_behavior;
    /**
     * The ID of the price object. You can use either `price` or `price_data`, but not both, to set or change this item's price. If you're updating an existing item without changing its price, omit both. When changing a subscription item's price, `quantity` is set to 1 unless a `quantity` parameter is provided.
     */
    public string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
    /**
     * Data used to generate a new [Price](https://docs.stripe.com/api/prices) object inline. You can use either `price` or `price_data`, but not both, to set or change this item's price. If you're updating an existing item without changing its price, omit both.
     */
    public \StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post\PriceDataDTO $price_data;
    /**
     * Determines how to handle [prorations](https://docs.stripe.com/billing/subscriptions/prorations) when the billing cycle changes (e.g., when switching plans, resetting `billing_cycle_anchor=now`, or starting a trial), or if an item's `quantity` changes. The default value is `create_prorations`.
     */
    public \StripeSDK\Enums\ProrationBehavior\SubscriptionCancelEnum $proration_behavior;
    /**
     * If set, the proration will be calculated as though the subscription was updated at the given time. This can be used to apply the same proration that was previewed with the [upcoming invoice](/api/invoices/create_preview) endpoint.
     * Format: unix-time
     */
    public int $proration_date;
    /**
     * The quantity you'd like to apply to the subscription item you're creating.
     */
    public int $quantity;
    /**
     * A list of [Tax Rate](https://docs.stripe.com/api/tax_rates) ids. These Tax Rates will override the [`default_tax_rates`](https://docs.stripe.com/api/subscriptions/create#create_subscription-default_tax_rates) on the Subscription. When updating, pass an empty string to remove previously-defined tax rates.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $tax_rates;
}
