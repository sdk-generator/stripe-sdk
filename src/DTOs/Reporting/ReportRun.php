<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Reporting;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{File, FinancialReportingFinanceReportRunRunParameters};

final class ReportRun extends DTO
{
    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $error;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'reporting.report_run';

    #[Required]
    public FinancialReportingFinanceReportRunRunParameters $parameters;

    #[Required, Length(max: 5000)]
    public string $report_type;

    public ?File $result;

    #[Required, Length(max: 5000)]
    public string $status;

    public ?int $succeeded_at;
}
