<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{ReportingCategory, Timezone};

final class PostReportingReportRunsBodyParameters extends DTO
{
    public StringMap $columns;

    public string $connected_account;

    public string $currency;

    public int $interval_end;

    public int $interval_start;

    public string $payout;

    #[Length(max: 5000)]
    public ReportingCategory $reporting_category;

    #[Length(max: 5000)]
    public Timezone $timezone;
}
