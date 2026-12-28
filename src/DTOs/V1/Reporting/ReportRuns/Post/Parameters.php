<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Reporting\ReportRuns\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Reporting\ReportRuns\Post\{ParametersReportingCategory, ParametersTimezone};

final class Parameters extends DTO
{
    public StringMap $columns;

    public string $connected_account;

    public string $currency;

    public int $interval_end;

    public int $interval_start;

    public string $payout;

    #[Length(max: 5000)]
    public ParametersReportingCategory $reporting_category;

    #[Length(max: 5000)]
    public ParametersTimezone $timezone;
}
