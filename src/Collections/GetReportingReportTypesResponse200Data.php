<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Reporting\ReportType;
use \TypedArray\TypedCollection;

final class GetReportingReportTypesResponse200Data extends TypedCollection
{
    protected ReportType $type;
}
