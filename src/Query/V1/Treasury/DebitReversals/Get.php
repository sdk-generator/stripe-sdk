<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Treasury\DebitReversals;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Treasury\DebitReversals\Get\{QueryResolution, QueryStatus};

final class Get extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Required]
    public string $financial_account;

    public int $limit;

    #[Length(max: 5000)]
    public string $received_debit;

    public QueryResolution $resolution;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;
}
