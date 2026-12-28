<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Reporting;

use \StripeSDK\DTOs\Reporting\ReportRun;
use \TypedArray\TypedCollection;

final class ReportRunArray extends TypedCollection
{
    protected ReportRun $type;
}
