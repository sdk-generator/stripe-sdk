<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Reporting;

use \StripeSDK\DTOs\Reporting\ReportType;
use \TypedArray\TypedCollection;

final class ReportTypeArray extends TypedCollection
{
    protected ReportType $type;
}
