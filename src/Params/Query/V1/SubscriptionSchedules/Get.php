<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\SubscriptionSchedules;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'canceled_at' => 'canceled_at',
            'completed_at' => 'completed_at',
            'created' => 'created',
            'customer' => 'customer',
            'customer_account' => 'customer_account',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'released_at' => 'released_at',
            'scheduled' => 'scheduled',
            'starting_after' => 'starting_after',
        ],
    ];

    protected const array SERIALIZATION = [
        'canceled_at' => 'nested',
        'completed_at' => 'nested',
        'created' => 'nested',
        'expand' => 'nested',
        'released_at' => 'nested',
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
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?\StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\CanceledAtDTO $canceled_at;
    public ?\StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\CompletedAtDTO $completed_at;
    public ?\StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\QueryCreatedDTO $created;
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
    public ?\StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\ReleasedAtDTO $released_at;
    public ?bool $scheduled;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }

    public function __construct(\StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\CanceledAtDTO|null|\SDKGenerator\Runtime\Omitted $canceled_at = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\CompletedAtDTO|null|\SDKGenerator\Runtime\Omitted $completed_at = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer_account = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Query\ReleasedAtDTO|null|\SDKGenerator\Runtime\Omitted $released_at = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $scheduled = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($canceled_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->canceled_at = $canceled_at;
        }
        if ($completed_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->completed_at = $completed_at;
        }
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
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
        if ($released_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->released_at = $released_at;
        }
        if ($scheduled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->scheduled = $scheduled;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        $this->validateLevel('request');
    }
}
