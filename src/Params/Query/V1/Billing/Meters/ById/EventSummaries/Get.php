<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Billing\Meters\ById\EventSummaries;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'end_time',
        'start_time',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'customer' => 'customer',
            'end_time' => 'end_time',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'start_time' => 'start_time',
            'starting_after' => 'starting_after',
            'value_grouping_window' => 'value_grouping_window',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    public int $end_time;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public int $start_time;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Billing\Meters\ById\EventSummaries\Get\Query\GroupingWindowEnum $value_grouping_window;

    public function __construct(string $customer, int $end_time, int $start_time, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Billing\Meters\ById\EventSummaries\Get\Query\GroupingWindowEnum|null|\SDKGenerator\Runtime\Omitted $value_grouping_window = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->customer = $customer;
        $this->end_time = $end_time;
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->start_time = $start_time;
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($value_grouping_window !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->value_grouping_window = $value_grouping_window;
        }
        $this->validateLevel('request');
    }
}
