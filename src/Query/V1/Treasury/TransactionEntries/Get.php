<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Treasury\TransactionEntries;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query\Created\Option1;
use \StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Query\EffectiveAt\Option1 as EffectiveAtOption1;
use \StripeSDK\Enums\V1\Treasury\TransactionEntries\Get\QueryOrderBy;

final class Get extends QueryParams
{
    public int|Option1 $created;

    public int|EffectiveAtOption1 $effective_at;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    public QueryOrderBy $order_by;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public string $transaction;
}
