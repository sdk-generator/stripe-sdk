<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostReportingReportRunsBody extends DTO
{
    public StringMap $expand;

    public PostReportingReportRunsBodyParameters $parameters;

    #[Required]
    public string $report_type;
}
