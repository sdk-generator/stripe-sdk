<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Identity\VerificationReports;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByReport extends UriParams
{
    #[Length(max: 5000)]
    public string $report;
}
