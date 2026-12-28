<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Reporting\ReportRuns;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Reporting\ReportRuns\Post\Parameters;

final class Post extends DTO
{
    public StringMap $expand;

    public Parameters $parameters;

    #[Required]
    public string $report_type;
}
