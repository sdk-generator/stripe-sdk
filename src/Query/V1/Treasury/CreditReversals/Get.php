<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Treasury\CreditReversals;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\CreditReversalStatus;

final class Get extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    #[Length(max: 5000)]
    public string $received_credit;

    #[Length(max: 5000)]
    public string $starting_after;

    public CreditReversalStatus $status;
}
