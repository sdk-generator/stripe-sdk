<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Reporting\ReportRun;
use \TypedArray\TypedCollection;

final class GetReportingReportRunsResponse200Data extends TypedCollection
{
    protected ReportRun $type;
}
