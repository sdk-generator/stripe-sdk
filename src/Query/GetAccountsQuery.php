<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\Get\Query\Created\Option1;

final class GetAccountsQuery extends QueryParams
{
    public int|Option1 $created;

    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public string $starting_after;
}
