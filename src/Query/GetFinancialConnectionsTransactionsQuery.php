<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\FinancialConnections\Transactions\Get\Query\TransactionRefresh;
use \StripeSDK\DTOs\V1\FinancialConnections\Transactions\Get\Query\TransactedAt\Option1;

final class GetFinancialConnectionsTransactionsQuery extends QueryParams
{
    #[Required, Length(max: 5000)]
    public string $account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public int|Option1 $transacted_at;

    public TransactionRefresh $transaction_refresh;
}
