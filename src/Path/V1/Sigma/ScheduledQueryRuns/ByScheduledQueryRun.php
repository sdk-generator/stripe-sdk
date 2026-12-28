<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Sigma\ScheduledQueryRuns;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByScheduledQueryRun extends UriParams
{
    #[Length(max: 5000)]
    public string $scheduled_query_run;
}
