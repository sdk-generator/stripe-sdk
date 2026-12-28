<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Reporting\ReportRuns;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByReportRun extends UriParams
{
    #[Length(max: 5000)]
    public string $report_run;
}
