<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class EndingBeforeExpandLimitStartingAfterQuerybc123874 extends QueryParams
{
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public string $starting_after;
}
