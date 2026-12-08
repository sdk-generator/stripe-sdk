<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Subscriptions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'automatic_tax' => 'automatic_tax',
            'collection_method' => 'collection_method',
            'created' => 'created',
            'current_period_end' => 'current_period_end',
            'current_period_start' => 'current_period_start',
            'customer' => 'customer',
            'customer_account' => 'customer_account',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'price' => 'price',
            'starting_after' => 'starting_after',
            'status' => 'status',
            'test_clock' => 'test_clock',
        ],
    ];

    protected const array SERIALIZATION = [
        'automatic_tax' => 'nested',
        'created' => 'nested',
        'current_period_end' => 'nested',
        'current_period_start' => 'nested',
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
        'price' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
        'test_clock' => [
            'maxLength' => 5000,
        ],
    ];

    public ?\StripeSDK\DTOs\V1\Subscriptions\Get\Query\AutomaticTaxDTO $automatic_tax;
    public ?\StripeSDK\Enums\V1\Subscriptions\Get\Query\CollectionMethodEnum $collection_method;
    public ?\StripeSDK\DTOs\V1\Subscriptions\Get\Query\QueryCreatedDTO $created;
    public ?\StripeSDK\DTOs\V1\Subscriptions\Get\Query\PeriodEndDTO $current_period_end;
    public ?\StripeSDK\DTOs\V1\Subscriptions\Get\Query\PeriodStartDTO $current_period_start;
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
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Subscriptions\Get\Query\QueryStatusEnum $status;
    public ?string $test_clock {
        set {
            $this->assigning('test_clock', $value);
            $this->test_clock = $value;
        }
    }

    public function __construct(\StripeSDK\DTOs\V1\Subscriptions\Get\Query\AutomaticTaxDTO|null|\SDKGenerator\Runtime\Omitted $automatic_tax = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Subscriptions\Get\Query\CollectionMethodEnum|null|\SDKGenerator\Runtime\Omitted $collection_method = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Subscriptions\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Subscriptions\Get\Query\PeriodEndDTO|null|\SDKGenerator\Runtime\Omitted $current_period_end = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Subscriptions\Get\Query\PeriodStartDTO|null|\SDKGenerator\Runtime\Omitted $current_period_start = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer_account = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $price = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Subscriptions\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $test_clock = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($automatic_tax !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->automatic_tax = $automatic_tax;
        }
        if ($collection_method !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->collection_method = $collection_method;
        }
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
        }
        if ($current_period_end !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->current_period_end = $current_period_end;
        }
        if ($current_period_start !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->current_period_start = $current_period_start;
        }
        if ($customer !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer = $customer;
        }
        if ($customer_account !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer_account = $customer_account;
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
        if ($price !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->price = $price;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($test_clock !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->test_clock = $test_clock;
        }
        $this->validateLevel('request');
    }
}
