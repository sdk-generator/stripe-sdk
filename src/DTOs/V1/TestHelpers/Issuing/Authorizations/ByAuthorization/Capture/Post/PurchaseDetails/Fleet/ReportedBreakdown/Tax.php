<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\ReportedBreakdown;

use \SDKRuntime\Models\DTO;

final class Tax extends DTO
{
    public string $local_amount_decimal;

    public string $national_amount_decimal;
}
