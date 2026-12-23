<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Accounts\ByAccount\ExternalAccounts\Get\QueryObjectModel;

final class GetAccountsAccountExternalAccountsQuery extends QueryParams
{
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public QueryObjectModel $object;

    public string $starting_after;
}
