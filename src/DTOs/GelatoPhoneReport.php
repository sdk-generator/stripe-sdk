<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\GelatoDocumentReportStatus;

final class GelatoPhoneReport extends DTO
{
    public ?GelatoPhoneReportError $error;

    #[Length(max: 5000), NullableField]
    public ?string $phone;

    #[Required]
    public GelatoDocumentReportStatus $status;
}
