<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Treasury\TransactionEntries;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'financial_account',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'created' => 'created',
            'effective_at' => 'effective_at',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'financial_account' => 'financial_account',
            'limit' => 'limit',
            'order_by' => 'order_by',
            'starting_after' => 'starting_after',
            'transaction' => 'transaction',
        ],
    ];

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'effective_at' => 'nested',
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
        'transaction' => [
            'maxLength' => 5000,
        ],
    ];

    public ?\StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query\QueryCreatedDTO $created;
    public ?\StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query\EffectiveAtDTO $effective_at;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public string $financial_account;
    public ?int $limit;
    public ?\StripeSDK\Enums\V1\Treasury\TransactionEntries\Get\Query\OrderByEnum $order_by;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?string $transaction {
        set {
            $this->assigning('transaction', $value);
            $this->transaction = $value;
        }
    }

    public function __construct(string $financial_account, \StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query\EffectiveAtDTO|null|\SDKGenerator\Runtime\Omitted $effective_at = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Treasury\TransactionEntries\Get\Query\OrderByEnum|null|\SDKGenerator\Runtime\Omitted $order_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $transaction = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
        }
        if ($effective_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->effective_at = $effective_at;
        }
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
        if ($order_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->order_by = $order_by;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($transaction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->transaction = $transaction;
        }
        $this->validateLevel('request');
    }
}
