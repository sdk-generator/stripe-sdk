<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateForceCapture\Post\PurchaseDetails\Fleet\ReportedBreakdown;

use \SDKRuntime\Models\DTO;

final class Tax extends DTO
{
    public string $local_amount_decimal;

    public string $national_amount_decimal;
}
