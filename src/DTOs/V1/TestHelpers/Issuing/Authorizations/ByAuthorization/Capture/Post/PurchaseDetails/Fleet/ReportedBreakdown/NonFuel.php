<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\ReportedBreakdown;

use \SDKRuntime\Models\DTO;

final class NonFuel extends DTO
{
    public string $gross_amount_decimal;
}
