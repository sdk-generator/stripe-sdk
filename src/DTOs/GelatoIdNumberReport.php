<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{GelatoDocumentReportStatus, GelatoIdNumberReportIdNumberType};

final class GelatoIdNumberReport extends DTO
{
    public ?GelatoDataIdNumberReportDate $dob;

    public ?GelatoIdNumberReportError $error;

    #[Length(max: 5000), NullableField]
    public ?string $first_name;

    #[Length(max: 5000), NullableField]
    public ?string $id_number;

    public ?GelatoIdNumberReportIdNumberType $id_number_type;

    #[Length(max: 5000), NullableField]
    public ?string $last_name;

    #[Required]
    public GelatoDocumentReportStatus $status;
}
