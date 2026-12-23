<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetAccountsQueryCreatedOption1;

final class GetAccountsQuery extends QueryParams
{
    public int|GetAccountsQueryCreatedOption1 $created;

    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public string $starting_after;
}
