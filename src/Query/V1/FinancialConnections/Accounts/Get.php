<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\FinancialConnections\Accounts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\FinancialConnections\Accounts\Get\Query\AccountHolder;

final class Get extends QueryParams
{
    public AccountHolder $account_holder;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $session;

    #[Length(max: 5000)]
    public string $starting_after;
}
