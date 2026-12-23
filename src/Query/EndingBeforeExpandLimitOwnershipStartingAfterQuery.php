<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class EndingBeforeExpandLimitOwnershipStartingAfterQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Required, Length(max: 5000)]
    public string $ownership;

    #[Length(max: 5000)]
    public string $starting_after;
}
