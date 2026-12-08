<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Treasury\DebitReversals;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'financial_account',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'financial_account' => 'financial_account',
            'limit' => 'limit',
            'received_debit' => 'received_debit',
            'resolution' => 'resolution',
            'starting_after' => 'starting_after',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'received_debit' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public string $financial_account;
    public ?int $limit;
    public ?string $received_debit {
        set {
            $this->assigning('received_debit', $value);
            $this->received_debit = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Treasury\DebitReversals\Get\Query\QueryResolutionEnum $resolution;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Treasury\DebitReversals\Get\Query\QueryStatusEnum $status;

    public function __construct(string $financial_account, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $received_debit = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Treasury\DebitReversals\Get\Query\QueryResolutionEnum|null|\SDKGenerator\Runtime\Omitted $resolution = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Treasury\DebitReversals\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->financial_account = $financial_account;
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($received_debit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->received_debit = $received_debit;
        }
        if ($resolution !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->resolution = $resolution;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
