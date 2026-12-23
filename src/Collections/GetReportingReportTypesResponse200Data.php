<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ReportingReportType;
use \TypedArray\TypedCollection;

final class GetReportingReportTypesResponse200Data extends TypedCollection
{
    protected ReportingReportType $type;
}
