<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{
    GetTreasuryTransactionEntriesQueryCreatedOption1, GetTreasuryTransactionEntriesQueryEffectiveAtOption1
};
use \StripeSDK\Enums\OrderBy;

final class GetTreasuryTransactionEntriesQuery extends QueryParams
{
    public int|GetTreasuryTransactionEntriesQueryCreatedOption1 $created;

    public int|GetTreasuryTransactionEntriesQueryEffectiveAtOption1 $effective_at;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    public OrderBy $order_by;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public string $transaction;
}
