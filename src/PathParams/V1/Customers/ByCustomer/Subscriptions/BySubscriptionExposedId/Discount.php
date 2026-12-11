<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId;

final class Discount extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'subscription_exposed_id',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'subscription_exposed_id' => [
            'maxLength' => 5000,
        ],
    ];

    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    public string $subscription_exposed_id {
        set {
            $this->assigning('subscription_exposed_id', $value);
            $this->subscription_exposed_id = $value;
        }
    }

    public function __construct(string $customer, string $subscription_exposed_id)
    {
        $this->customer = $customer;
        $this->subscription_exposed_id = $subscription_exposed_id;
        $this->validateLevel('request');
    }
}
