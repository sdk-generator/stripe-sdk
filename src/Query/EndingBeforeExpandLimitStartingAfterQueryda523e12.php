<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class EndingBeforeExpandLimitStartingAfterQueryda523e12 extends QueryParams
{
    #[Length(max: 500)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 500)]
    public string $starting_after;
}
