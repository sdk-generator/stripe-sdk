<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\AccountHolderEndingBeforeExpandLimitSessionStartingAfterQueryAccountHolder;

final class AccountHolderEndingBeforeExpandLimitSessionStartingAfterQuery extends QueryParams
{
    public AccountHolderEndingBeforeExpandLimitSessionStartingAfterQueryAccountHolder $account_holder;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $session;

    #[Length(max: 5000)]
    public string $starting_after;
}
