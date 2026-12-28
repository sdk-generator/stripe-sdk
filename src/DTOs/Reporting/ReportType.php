<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Reporting;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class ReportType extends DTO
{
    #[Required]
    public int $data_available_end;

    #[Required]
    public int $data_available_start;

    public ?Strings $default_columns;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'reporting.report_type';

    #[Required]
    public int $updated;

    #[Required]
    public int $version;
}
