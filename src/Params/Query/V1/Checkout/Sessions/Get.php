<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Checkout\Sessions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'created' => 'created',
            'customer' => 'customer',
            'customer_account' => 'customer_account',
            'customer_details' => 'customer_details',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'payment_intent' => 'payment_intent',
            'payment_link' => 'payment_link',
            'starting_after' => 'starting_after',
            'status' => 'status',
            'subscription' => 'subscription',
        ],
    ];

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'customer_details' => 'nested',
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'customer_account' => [
            'maxLength' => 5000,
        ],
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'payment_intent' => [
            'maxLength' => 5000,
        ],
        'payment_link' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
        'subscription' => [
            'maxLength' => 5000,
        ],
    ];

    public ?\StripeSDK\DTOs\V1\Checkout\Sessions\Get\Query\QueryCreatedDTO $created;
    public ?string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    public ?string $customer_account {
        set {
            $this->assigning('customer_account', $value);
            $this->customer_account = $value;
        }
    }
    public ?\StripeSDK\DTOs\V1\Checkout\Sessions\Get\Query\CustomerDetailsDTO $customer_details;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?string $payment_intent {
        set {
            $this->assigning('payment_intent', $value);
            $this->payment_intent = $value;
        }
    }
    public ?string $payment_link {
        set {
            $this->assigning('payment_link', $value);
            $this->payment_link = $value;
        }
    }
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Checkout\Sessions\Get\Query\QueryStatusEnum $status;
    public ?string $subscription {
        set {
            $this->assigning('subscription', $value);
            $this->subscription = $value;
        }
    }

    public function __construct(\StripeSDK\DTOs\V1\Checkout\Sessions\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer_account = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Checkout\Sessions\Get\Query\CustomerDetailsDTO|null|\SDKGenerator\Runtime\Omitted $customer_details = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $payment_intent = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $payment_link = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Checkout\Sessions\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $subscription = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
        }
        if ($customer !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer = $customer;
        }
        if ($customer_account !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer_account = $customer_account;
        }
        if ($customer_details !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer_details = $customer_details;
        }
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($payment_intent !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payment_intent = $payment_intent;
        }
        if ($payment_link !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payment_link = $payment_link;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($subscription !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subscription = $subscription;
        }
        $this->validateLevel('request');
    }
}
