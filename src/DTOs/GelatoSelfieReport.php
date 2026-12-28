<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\GelatoDocumentReportStatus;

final class GelatoSelfieReport extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $document;

    public ?GelatoSelfieReportError $error;

    #[Length(max: 5000), NullableField]
    public ?string $selfie;

    #[Required]
    public GelatoDocumentReportStatus $status;
}
