<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Treasury\Transactions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\StatusTransitions;
use \StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\Created\Option1;
use \StripeSDK\Enums\Treasury\TransactionStatus;
use \StripeSDK\Enums\V1\Treasury\Transactions\Get\QueryOrderBy;

final class Get extends QueryParams
{
    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    public QueryOrderBy $order_by;

    #[Length(max: 5000)]
    public string $starting_after;

    public TransactionStatus $status;

    public StatusTransitions $status_transitions;
}
