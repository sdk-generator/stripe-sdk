<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Treasury\Transactions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'financial_account',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'expand' => 'nested',
        'status_transitions' => 'nested',
    ];

    protected const array VALIDATION = [
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?\StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\QueryCreatedDTO $created;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\StringMaxLength5000Array $expand;
    public string $financial_account;
    public ?int $limit;
    public ?\StripeSDK\Enums\OrderBy\TreasuryTransactionsEnum $order_by;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\Status\TreasuryTransactionEnum $status;
    public ?\StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\StatusTransitionsDTO $status_transitions;

    public function __construct(string $financial_account, \StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\StringMaxLength5000Array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\OrderBy\TreasuryTransactionsEnum|null|\SDKGenerator\Runtime\Omitted $order_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\Status\TreasuryTransactionEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\StatusTransitionsDTO|null|\SDKGenerator\Runtime\Omitted $status_transitions = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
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
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($status_transitions !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status_transitions = $status_transitions;
        }
        $this->validateLevel('request');
    }
}
