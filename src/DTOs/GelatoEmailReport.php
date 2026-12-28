<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\GelatoDocumentReportStatus;

final class GelatoEmailReport extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $email;

    public ?GelatoEmailReportError $error;

    #[Required]
    public GelatoDocumentReportStatus $status;
}
