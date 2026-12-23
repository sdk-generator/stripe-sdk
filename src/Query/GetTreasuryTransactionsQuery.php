<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\StatusTransitions;
use \StripeSDK\DTOs\V1\Treasury\Transactions\Get\Query\Created\Option1;
use \StripeSDK\Enums\{OrderBy2, Status53};

final class GetTreasuryTransactionsQuery extends QueryParams
{
    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    public OrderBy2 $order_by;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status53 $status;

    public StatusTransitions $status_transitions;
}
