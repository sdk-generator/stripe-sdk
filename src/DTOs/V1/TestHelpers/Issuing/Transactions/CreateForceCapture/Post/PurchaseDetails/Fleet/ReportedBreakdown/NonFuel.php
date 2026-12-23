<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateForceCapture\Post\PurchaseDetails\Fleet\ReportedBreakdown;

use \SDKRuntime\Models\DTO;

final class NonFuel extends DTO
{
    public string $gross_amount_decimal;
}
