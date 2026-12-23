<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{GetTreasuryTransactionsQueryCreatedOption1, GetTreasuryTransactionsQueryStatusTransitions};
use \StripeSDK\Enums\{OrderBy2, Status51};

final class GetTreasuryTransactionsQuery extends QueryParams
{
    public int|GetTreasuryTransactionsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    public OrderBy2 $order_by;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status51 $status;

    public GetTreasuryTransactionsQueryStatusTransitions $status_transitions;
}
