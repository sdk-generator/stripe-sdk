<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class GelatoVerificationReportOptions extends DTO
{
    public GelatoReportDocumentOptions $document;

    public stdClass $id_number;
}
