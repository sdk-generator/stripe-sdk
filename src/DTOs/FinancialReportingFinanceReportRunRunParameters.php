<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class FinancialReportingFinanceReportRunRunParameters extends DTO
{
    public Strings $columns;

    #[Length(max: 5000)]
    public string $connected_account;

    public string $currency;

    public int $interval_end;

    public int $interval_start;

    #[Length(max: 5000)]
    public string $payout;

    #[Length(max: 5000)]
    public string $reporting_category;

    #[Length(max: 5000)]
    public string $timezone;
}
