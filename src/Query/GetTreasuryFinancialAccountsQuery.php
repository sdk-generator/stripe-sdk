<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetTreasuryFinancialAccountsQueryCreatedOption1;
use \StripeSDK\Enums\Status49;

final class GetTreasuryFinancialAccountsQuery extends QueryParams
{
    public int|GetTreasuryFinancialAccountsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status49 $status;
}
