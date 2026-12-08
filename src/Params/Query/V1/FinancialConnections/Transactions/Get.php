<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\FinancialConnections\Transactions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'account',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'account' => 'account',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'starting_after' => 'starting_after',
            'transacted_at' => 'transacted_at',
            'transaction_refresh' => 'transaction_refresh',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'transacted_at' => 'nested',
        'transaction_refresh' => 'nested',
    ];

    protected const array VALIDATION = [
        'account' => [
            'maxLength' => 5000,
        ],
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public string $account {
        set {
            $this->assigning('account', $value);
            $this->account = $value;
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
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\DTOs\V1\FinancialConnections\Transactions\Get\Query\TransactedAtDTO $transacted_at;
    public ?\StripeSDK\DTOs\V1\FinancialConnections\Transactions\Get\Query\TransactionRefreshDTO $transaction_refresh;

    public function __construct(string $account, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\FinancialConnections\Transactions\Get\Query\TransactedAtDTO|null|\SDKGenerator\Runtime\Omitted $transacted_at = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\FinancialConnections\Transactions\Get\Query\TransactionRefreshDTO|null|\SDKGenerator\Runtime\Omitted $transaction_refresh = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->account = $account;
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($transacted_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->transacted_at = $transacted_at;
        }
        if ($transaction_refresh !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->transaction_refresh = $transaction_refresh;
        }
        $this->validateLevel('request');
    }
}
